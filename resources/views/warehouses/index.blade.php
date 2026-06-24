@extends('layouts.app')
@section('title', 'Warehouses')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Warehouses</h1>
    <a href="{{ route('warehouses.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
        + New Warehouse
    </a>
</div>

{{-- Search --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('warehouses.index') }}" class="flex gap-3 items-end">
        <div class="flex-1">
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by name or address..."
                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          focus:ring-2 focus:ring-indigo-500">
        </div>
        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            Search
        </button>
        <a href="{{ route('warehouses.index') }}"
           class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600
                  text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg text-sm font-medium">
            Reset
        </a>
    </form>
</div>

{{-- Results count --}}
<div class="mb-3 text-sm text-gray-500 dark:text-gray-400">
    Showing {{ $warehouses->firstItem() ?? 0 }}–{{ $warehouses->lastItem() ?? 0 }}
    of {{ $warehouses->total() }} warehouses
</div>

<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($warehouses as $warehouse)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-6 py-4 text-sm text-gray-500">{{ $warehouse->warehouse_id }}</td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $warehouse->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $warehouse->address ?? '—' }}</td>
                <td class="px-6 py-4 text-sm flex gap-2">
                    <a href="{{ route('warehouses.edit', $warehouse->warehouse_id) }}"
                       class="text-indigo-600 hover:underline">Edit</a>
                    <form method="POST"
                          action="{{ route('warehouses.destroy', $warehouse->warehouse_id) }}"
                          onsubmit="return confirm('Delete this warehouse?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                    @if(request('search'))
                        No warehouses match "{{ request('search') }}".
                        <a href="{{ route('warehouses.index') }}" class="text-indigo-600 hover:underline ml-1">Clear</a>
                    @else
                        No warehouses found.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        {{ $warehouses->links() }}
    </div>
</div>
@endsection