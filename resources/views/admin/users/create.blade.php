<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex justify-between items-center bg-white shadow p-4">
        <h1 class="text-xl font-bold text-gray-700">➕ Add New User</h1>
        <a href="/admin/users" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-sm">← Back</a>
    </div>

    <div class="p-6 max-w-xl mx-auto">
        <div class="bg-white p-6 rounded-xl shadow">

            @if($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/admin/users" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-medium text-gray-600">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full mt-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Full name" required>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-600">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}"
                        class="w-full mt-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Alphanumeric only" required>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full mt-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Email address" required>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-600">Password</label>
                    <input type="password" name="password" id="createPassword"
                        oninput="checkStrength(this.value)"
                        class="w-full mt-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Min 8 character, must have letters and numbers" required>
                        <p class="text-xs text-gray-400 mt-1">⚠️ Password must contain letters and numbers (e.g. pass123)</p>
                    <!-- Password strength meter -->
                    <div class="mt-2 h-2 rounded bg-gray-200">
                        <div id="strengthBar" class="h-2 rounded transition-all duration-300" style="width:0%"></div>
                    </div>
                    <p id="strengthText" class="text-xs mt-1 text-gray-400"></p>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-600">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full mt-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Repeat password" required>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-600">Role</label>
                    <select name="role"
                        class="w-full mt-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="auditor" {{ old('role') === 'auditor' ? 'selected' : '' }}>Auditor</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Create User
                </button>
            </form>
        </div>
    </div>

    <script>
        function checkStrength(password) {
            const bar = document.getElementById('strengthBar');
            const text = document.getElementById('strengthText');
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            const levels = [
                { width: '0%', color: 'bg-gray-200', label: '' },
                { width: '25%', color: 'bg-red-500', label: '😟 Weak' },
                { width: '50%', color: 'bg-yellow-400', label: '😐 Fair' },
                { width: '75%', color: 'bg-blue-400', label: '🙂 Good' },
                { width: '100%', color: 'bg-green-500', label: '💪 Strong' },
            ];

            bar.className = `h-2 rounded transition-all duration-300 ${levels[strength].color}`;
            bar.style.width = levels[strength].width;
            text.textContent = levels[strength].label;
        }
    </script>

</body>
</html>
