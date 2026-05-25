<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Auditor Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex justify-between items-center bg-white shadow p-4">
        <h1 class="text-xl font-bold text-gray-700">📋 Auditor Dashboard</h1>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
            <form method="POST" action="/logout">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">Logout</button>
            </form>
        </div>
    </div>

    <div class="p-6">
        <div class="bg-white p-6 rounded-xl shadow mb-6">
            <h2 class="text-2xl font-semibold mb-1">Welcome, {{ auth()->user()->name }} 👋</h2>
            <p class="text-gray-500 text-sm">{{ auth()->user()->email }} &mdash;
                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded text-xs font-semibold">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="bg-indigo-500 text-white p-5 rounded-xl shadow">
                <div class="text-3xl mb-2">📋</div>
                <h3 class="text-lg font-bold">Audit Logs</h3>
                <p class="text-sm opacity-90">View activity logs</p>
            </div>
            <div class="bg-yellow-500 text-white p-5 rounded-xl shadow">
                <div class="text-3xl mb-2">📊</div>
                <h3 class="text-lg font-bold">Reports</h3>
                <p class="text-sm opacity-90">Check system reports</p>
            </div>
        </div>
    </div>

</body>
</html>
