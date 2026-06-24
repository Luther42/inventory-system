@extends('layouts.app')
@section('title', 'Log Detail')
@section('content')
<div class="max-w-4xl">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.logs.index') }}" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">← Back</a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Log Detail #{{ $activityLog->activity_log_id }}
        </h1>
    </div>

    {{-- Meta card --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <dl class="grid grid-cols-2 gap-4">
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">User</dt>
                <dd class="text-sm text-gray-900 dark:text-white mt-1">
                    {{ $activityLog->user->name ?? 'System' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Action</dt>
                <dd class="mt-1">
                    @php
                        $actionColors = [
                            'created' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            'updated' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                            'deleted' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                        ];
                        $colorClass = $actionColors[$activityLog->action] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full font-medium {{ $colorClass }}">
                        {{ ucfirst($activityLog->action ?? 'unknown') }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Table</dt>
                <dd class="text-sm font-mono text-gray-900 dark:text-white mt-1">
                    {{ $activityLog->table_name ?? '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Record ID</dt>
                <dd class="text-sm text-gray-900 dark:text-white mt-1">
                    #{{ $activityLog->record_id ?? '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</dt>
                <dd class="text-sm text-gray-900 dark:text-white mt-1">
                    {{ $activityLog->ip_address ?? '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</dt>
                <dd class="text-sm text-gray-900 dark:text-white mt-1">
                    {{ $activityLog->created_at?->format('M d, Y H:i:s') ?? '—' }}
                </dd>
            </div>
        </dl>
    </div>

    {{-- Diff view --}}
    @php
        $old = $activityLog->old_values;
        $new = $activityLog->new_values;
        $allKeys = collect(array_merge(
            array_keys((array) $old),
            array_keys((array) $new)
        ))->unique()->sort()->values();
    @endphp

    @if($allKeys->isNotEmpty())
    {{-- Side-by-side diff table --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Changes</h2>
        <div class="overflow-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700">
                        <th class="text-left py-2 pr-4 w-1/4">Field</th>
                        <th class="text-left py-2 pr-4 w-[37.5%]">Before</th>
                        <th class="text-left py-2 w-[37.5%]">After</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($allKeys as $key)
                    @php
                        $oldVal = $old[$key] ?? null;
                        $newVal = $new[$key] ?? null;
                        $changed = $oldVal !== $newVal;
                    @endphp
                    <tr class="{{ $changed ? 'bg-yellow-50 dark:bg-yellow-900/10' : '' }}">
                        <td class="py-2 pr-4 font-mono text-xs text-gray-500 dark:text-gray-400 font-medium">
                            {{ $key }}
                        </td>
                        <td class="py-2 pr-4">
                            @if($oldVal !== null)
                                <span class="{{ $changed ? 'text-red-600 dark:text-red-400' : 'text-gray-700 dark:text-gray-300' }} font-mono text-xs break-all">
                                    {{ is_array($oldVal) ? json_encode($oldVal) : $oldVal }}
                                </span>
                            @else
                                <span class="text-gray-300 dark:text-gray-600 italic text-xs">null</span>
                            @endif
                        </td>
                        <td class="py-2">
                            @if($newVal !== null)
                                <span class="{{ $changed ? 'text-green-600 dark:text-green-400' : 'text-gray-700 dark:text-gray-300' }} font-mono text-xs break-all">
                                    {{ is_array($newVal) ? json_encode($newVal) : $newVal }}
                                </span>
                            @else
                                <span class="text-gray-300 dark:text-gray-600 italic text-xs">null</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

@endsection