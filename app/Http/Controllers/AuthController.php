<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\TwoFactorCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Rate limiting — max 5 attempts per minute
        $key = 'login.'.Str::lower($request->email).'.'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->with('error', "Too many login attempts. Please try again in {$seconds} seconds.");
        }

        // AUTHENTICATION: Verify user login credentials against the database
        // Laravel uses PDO prepared statements — SQL injection safe
        if (Auth::attempt($request->only('email', 'password'))) {

            // Case-sensitive email check
            if (Auth::user()->email !== $request->email) {
                Auth::logout();
                RateLimiter::hit($key, 60);

                return back()->with('error', 'Invalid login credentials.');
            }

            RateLimiter::clear($key);

            $user = Auth::user();

            // Generate 2FA code
            $code = rand(100000, 999999);

            // Delete old codes and create new one
            TwoFactorCode::where('user_id', $user->id)->delete();
            TwoFactorCode::create([
                'user_id' => $user->id,
                'code' => $code,
                'expires_at' => now()->addMinutes(5),
            ]);

            // Store user id in session temporarily
            session(['2fa_user_id' => $user->id]);

            // Logout temporarily until 2FA is verified
            Auth::logout();

            return redirect('/2fa/verify');
        }

        // Increment failed attempts
        RateLimiter::hit($key, 60);
        $attempts = RateLimiter::attempts($key);
        $remaining = 5 - $attempts;

        // Log failed attempt
        ActivityLog::create([
            'user_id' => null,
            'activity' => 'Failed login attempt for email: '.$request->email,
        ]);

        return back()->with('error', "Invalid login credentials. {$remaining} attempt(s) remaining.");
    }

    public function show2fa()
    {
        // If no 2fa session, redirect to login
        if (! session('2fa_user_id')) {
            return redirect('/login');
        }

        // Get the code to display on screen
        $twoFactor = TwoFactorCode::where('user_id', session('2fa_user_id'))->latest()->first();

        return view('auth.2fa', compact('twoFactor'));
    }

    public function verify2fa(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $userId = session('2fa_user_id');

        if (! $userId) {
            return redirect('/login')->with('error', 'Session expired. Please login again.');
        }

        $twoFactor = TwoFactorCode::where('user_id', $userId)
            ->where('code', $request->code)
            ->first();

        // Check if code exists and not expired
        if (! $twoFactor || $twoFactor->expires_at->isPast()) {
            return back()->with('error', 'Invalid or expired code. Please login again.');
        }

        // Code is valid — log the user in
        Auth::loginUsingId($userId);
        $twoFactor->delete();
        session()->forget('2fa_user_id');

        $request->session()->regenerate();

        $user = Auth::user();

        // AAA: Accounting — log the login
        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'User logged in (2FA verified)',
        ]);

        return match ($user->role) {
            'admin' => redirect('/admin/dashboard'),
            default => redirect('/auditor/dashboard'),
        };
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'activity' => 'User logged out',
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
