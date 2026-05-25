<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // VIEW all users
    public function index()
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    // SHOW add form
    public function create()
    {
        return view('admin.users.create');
    }

    // STORE new user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users|alpha_num',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[A-Za-z])(?=.*[0-9]).+$/',
            'role' => 'required|in:admin,auditor',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Admin created user: '.$user->email,
        ]);

        return redirect('/admin/users')->with('success', 'User created successfully.');
    }

    // SHOW edit form
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // UPDATE user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$user->id.'|alpha_num',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,auditor',
            'password' => 'nullable|string|min:8|confirmed|regex:/^(?=.*[A-Za-z])(?=.*[0-9]).+$/',
        ]);
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Admin updated user: '.$user->email,
        ]);

        return redirect('/admin/users')->with('success', 'User updated successfully.');
    }

    // DELETE user
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect('/admin/users')->with('error', 'You cannot delete your own account.');
        }

        $email = $user->email;
        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Admin deleted user: '.$email,
        ]);

        return redirect('/admin/users')->with('success', 'User deleted successfully.');
    }

    // VIEW activity logs — bonus: activity dashboard
    public function logs()
    {
        $logs = ActivityLog::with('user')->latest('created_at')->get();

        return view('admin.logs', compact('logs'));
    }
}
