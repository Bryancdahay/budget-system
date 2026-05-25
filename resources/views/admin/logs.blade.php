<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Logs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex justify-between items-center bg-white shadow p-4">
        <h1 class="text-xl font-bold text-gray-700">📋 Activity Logs</h1>
        <div class="flex gap-3">
            <a href="/admin/dashboard" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-sm">← Dashboard</a>
            <form method="POST" action="/logout">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">Logout</button>
            </form>
        </div>
    </div>

    <div class="p-6">
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <h2 class="font-semibold text-gray-700">All Activity ({{ $logs->count() }} records)</h2>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">User</th>
                        <th class="px-4 py-3">Activity</th>
                        <th class="px-4 py-3">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium">
                            {{ $log->user ? $log->user->name : 'Guest/Unknown' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs
                                {{ str_contains($log->activity, 'logged in') ? 'bg-green-100 text-green-700' :
                                   (str_contains($log->activity, 'logged out') ? 'bg-gray-100 text-gray-600' :
                                   (str_contains($log->activity, 'Failed') ? 'bg-red-100 text-red-600' :
                                   'bg-blue-100 text-blue-700')) }}">
                                {{ $log->activity }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-400 text-xs">
                            {{ $log->created_at ? $log->created_at->format('M d, Y h:i A') : '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-400">No activity logs yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
