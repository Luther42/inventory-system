@extends('layouts.app')
@section('title', 'Stock Transactions')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Stock Transactions</h1>
    <a href="{{ route('stock-transactions.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
        + New Transaction
    </a>
</div>

{{-- Search and Filter --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('stock-transactions.index') }}" class="flex flex-wrap gap-3 items-end">

        {{-- Search --}}
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Search Product</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by product name..."
                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          focus:ring-2 focus:ring-indigo-500">
        </div>

        {{-- Type Filter --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Type</label>
            <select name="type"
                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                           focus:ring-2 focus:ring-indigo-500">
                <option value="">All Types</option>
                <option value="IN"         {{ request('type') === 'IN'         ? 'selected' : '' }}>IN</option>
                <option value="OUT"        {{ request('type') === 'OUT'        ? 'selected' : '' }}>OUT</option>
                <option value="ADJUSTMENT" {{ request('type') === 'ADJUSTMENT' ? 'selected' : '' }}>ADJUSTMENT</option>
            </select>
        </div>

        {{-- Warehouse Filter --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Warehouse</label>
            <select name="warehouse_id"
                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                           focus:ring-2 focus:ring-indigo-500">
                <option value="">All Warehouses</option>
                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->warehouse_id }}"
                            {{ request('warehouse_id') == $warehouse->warehouse_id ? 'selected' : '' }}>
                        {{ $warehouse->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Date From --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">From</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          focus:ring-2 focus:ring-indigo-500">
        </div>

        {{-- Date To --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">To</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          focus:ring-2 focus:ring-indigo-500">
        </div>

        {{-- Buttons --}}
        <div class="flex gap-2">
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Filter
            </button>
            <a href="{{ route('stock-transactions.index') }}"
               class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600
                      text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg text-sm font-medium">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Results count --}}
<div class="mb-3 text-sm text-gray-500 dark:text-gray-400">
    Showing {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }}
    of {{ $transactions->total() }} transactions
</div>

<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Warehouse</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($transactions as $tx)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-6 py-4 text-sm text-gray-500">{{ $tx->stock_transaction_id }}</td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                    {{ $tx->product->name ?? '—' }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $tx->warehouse->name ?? '—' }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full font-medium
                        {{ $tx->type === 'IN' ? 'bg-green-100 text-green-800' :
                           ($tx->type === 'OUT' ? 'bg-red-100 text-red-800' :
                           'bg-yellow-100 text-yellow-800') }}">
                        {{ $tx->type }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $tx->quantity }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $tx->user->name ?? '—' }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $tx->created_at->format('M d, Y H:i') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                    @if(request()->hasAny(['search', 'type', 'warehouse_id', 'date_from', 'date_to']))
                        No transactions match your filters.
                        <a href="{{ route('stock-transactions.index') }}"
                           class="text-indigo-600 hover:underline ml-1">Clear</a>
                    @else
                        No transactions found.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        {{ $transactions->links() }}
    </div>
</div>
@endsection