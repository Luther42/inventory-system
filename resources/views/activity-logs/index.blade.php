@extends('layouts.app')
@section('title', 'Audit Logs')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Audit Logs</h1>
    <p class="text-gray-500 dark:text-gray-400 mt-1">Complete history of all system actions</p>
</div>

{{-- Filters --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('admin.logs.index') }}" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Action</label>
            <select name="action" class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">All Actions</option>
                @foreach($actions as $action)
                <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Table</label>
            <select name="table_name" class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">All Tables</option>
                @foreach($tables as $table)
                <option value="{{ $table }}" {{ request('table_name') === $table ? 'selected' : '' }}>{{ $table }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Filter</button>
        <a href="{{ route('admin.logs.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">Reset</a>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Table</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Record</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-6 py-4 text-xs text-gray-500">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $log->user->name ?? 'System' }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full font-medium
                        {{ $log->action === 'created' ? 'bg-green-100 text-green-800' : ($log->action === 'deleted' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ ucfirst($log->action) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm font-mono text-gray-500">{{ $log->table_name }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">#{{ $log->record_id }}</td>
                <td class="px-6 py-4 text-sm">
                    <a href="{{ route('admin.logs.show', $log->activity_log_id) }}" class="text-indigo-600 hover:underline">View diff</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No logs found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $logs->links() }}</div>
</div>
@endsection