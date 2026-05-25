<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex justify-between items-center bg-white shadow p-4">
        <h1 class="text-xl font-bold text-gray-700">🛡️ Admin Dashboard</h1>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
            <form method="POST" action="/logout">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="p-6">
        <div class="bg-white p-6 rounded-xl shadow mb-6">
            <h2 class="text-2xl font-semibold mb-1">Welcome, {{ auth()->user()->name }} 👋</h2>
            <p class="text-gray-500 text-sm">{{ auth()->user()->email }} &mdash;
                <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-xs font-semibold">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </p>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">⚠️ {{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-2">
            <a href="/admin/users"
               class="bg-blue-500 text-white p-5 rounded-xl shadow hover:bg-blue-600 block transition">
                <div class="text-3xl mb-2">👥</div>
                <h3 class="text-lg font-bold">Users</h3>
                <p class="text-sm opacity-90">Manage system users</p>
            </a>

            <a href="/admin/logs"
               class="bg-indigo-500 text-white p-5 rounded-xl shadow hover:bg-indigo-600 block transition">
                <div class="text-3xl mb-2">📋</div>
                <h3 class="text-lg font-bold">Activity Logs</h3>
                <p class="text-sm opacity-90">View all user activity</p>
            </a>

            <div class="bg-green-500 text-white p-5 rounded-xl shadow">
                <div class="text-3xl mb-2">📊</div>
                <h3 class="text-lg font-bold">Reports</h3>
                <p class="text-sm opacity-90">View system reports</p>
            </div>

            <div class="bg-purple-500 text-white p-5 rounded-xl shadow">
                <div class="text-3xl mb-2">⚙️</div>
                <h3 class="text-lg font-bold">Settings</h3>
                <p class="text-sm opacity-90">System configuration</p>
            </div>
        </div>
    </div>

</body>
</html>
