<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Two-Factor Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-600 to-indigo-800 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8">

        <div class="flex justify-center mb-4">
            <div class="bg-indigo-600 text-white rounded-full w-14 h-14 flex items-center justify-center text-2xl">
                🔒
            </div>
        </div>

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Two-Factor Authentication</h2>
        <p class="text-center text-gray-500 text-sm mb-6">Enter the 6-digit code below to continue</p>

        {{-- Display the code on screen --}}
        @if($twoFactor && ! $twoFactor->expires_at->isPast())
            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 mb-6 text-center">
                <p class="text-sm text-indigo-500 mb-1">Your verification code:</p>
                <p class="text-4xl font-bold tracking-widest text-indigo-700">
                    {{ $twoFactor->code }}
                </p>
                <p class="text-xs text-gray-400 mt-2">
                    Expires at: {{ $twoFactor->expires_at->format('h:i A') }}
                </p>
            </div>
        @else
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 text-center">
                <p class="text-red-500 text-sm">Code expired. Please <a href="/login" class="underline font-semibold">login again</a>.</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm text-center">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/2fa/verify" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-medium text-gray-600">Enter 6-Digit Code</label>
                <input type="text" name="code" maxlength="6"
                    class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-center text-2xl tracking-widest"
                    placeholder="______" required autofocus>
                @error('code')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                ✅ Verify Code
            </button>

            <a href="/login"
               class="block text-center text-sm text-gray-400 hover:text-gray-600 mt-2">
                ← Back to Login
            </a>
        </form>

    </div>

</body>
</html>
