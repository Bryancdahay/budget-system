<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-600 to-indigo-800 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8">

        <div class="flex justify-center mb-4">
            <div class="bg-blue-600 text-white rounded-full w-14 h-14 flex items-center justify-center text-2xl font-bold">
                🔐
            </div>
        </div>

        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">Welcome Back</h2>
        <p class="text-center text-gray-500 mb-6">Login to your account</p>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-600 p-3 rounded mb-4 text-sm text-center">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-600 p-3 rounded mb-4 text-sm text-center">
                ✅ {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-medium text-gray-600">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter your email" required autocomplete="email">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-600">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="passwordInput"
                        class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" onclick="togglePassword()"
                        class="absolute right-3 top-4 text-gray-400 text-sm hover:text-gray-600">
                        👁
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                🔑 Login
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 mt-6">
            Protected by secure authentication &amp; rate limiting
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>
