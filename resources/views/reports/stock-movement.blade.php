@extends('layouts.app')
@section('title', 'Stock Movement Report')
@section('content')

<div class="flex justify-between items-center mb-6 no-print">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Stock Movement Report
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            {{ \Carbon\Carbon::parse($dateFrom)->format('F d, Y') }} —
            {{ \Carbon\Carbon::parse($dateTo)->format('F d, Y') }}
        </p>
    </div>
    <button onclick="window.print()"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 
                   rounded-lg text-sm font-medium">
        🖨️ Print Report
    </button>
</div>

{{-- Date Filter --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6 no-print">
    <form method="GET" action="{{ route('reports.stock-movement') }}"
          class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}"
                   class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2
                          text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
            <input type="date" name="date_to" value="{{ $dateTo }}"
                   class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2
                          text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>
        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2
                       rounded-lg text-sm font-medium">
            Apply
        </button>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-gray-500 uppercase">Total Transactions</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
            {{ number_format($totalTx) }}
        </p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-green-600 uppercase font-medium">Total IN</p>
        <p class="text-2xl font-bold text-green-600 mt-1">
            {{ number_format($totalIn) }}
        </p>
        <p class="text-xs text-gray-400">units received</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-red-600 uppercase font-medium">Total OUT</p>
        <p class="text-2xl font-bold text-red-600 mt-1">
            {{ number_format($totalOut) }}
        </p>
        <p class="text-xs text-gray-400">units released</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-yellow-600 uppercase font-medium">Adjustments</p>
        <p class="text-2xl font-bold text-yellow-600 mt-1">
            {{ number_format($totalAdjustment) }}
        </p>
        <p class="text-xs text-gray-400">units adjusted</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Daily Movement Table --}}
    <div class="lg:col-span-2">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
            Daily Breakdown
        </h2>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Date
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-green-600 uppercase">
                            IN
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-red-600 uppercase">
                            OUT
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-yellow-600 uppercase">
                            ADJ
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Txns
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($movements as $movement)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-3 text-sm font-medium text-gray-900 dark:text-white">
                            {{ \Carbon\Carbon::parse($movement->date)->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-3 text-sm text-right font-medium text-green-600">
                            {{ $movement->total_in > 0 ? '+' . number_format($movement->total_in) : '—' }}
                        </td>
                        <td class="px-6 py-3 text-sm text-right font-medium text-red-600">
                            {{ $movement->total_out > 0 ? '-' . number_format($movement->total_out) : '—' }}
                        </td>
                        <td class="px-6 py-3 text-sm text-right font-medium text-yellow-600">
                            {{ $movement->total_adjustment > 0 ? number_format($movement->total_adjustment) : '—' }}
                        </td>
                        <td class="px-6 py-3 text-sm text-right text-gray-500">
                            {{ $movement->transaction_count }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No transactions in this period.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top Products --}}
    <div>
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
            Top 5 Most Moved
        </h2>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            @forelse($topProducts as $index => $product)
            <div class="px-6 py-4 {{ $index < count($topProducts) - 1
                ? 'border-b border-gray-200 dark:border-gray-700' : '' }}">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-3">
                        <span class="text-lg font-bold text-gray-300 dark:text-gray-600 w-6">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $product->name }}
                            </p>
                            <p class="text-xs font-mono text-gray-400">
                                {{ $product->stock_keeping_unit }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-indigo-600">
                            {{ number_format($product->total_moved) }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $product->tx_count }} txns
                        </p>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-4 text-center text-gray-500 text-sm">
                No data available.
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        nav { display: none !important; }
        body { background: white !important; }
        .shadow { box-shadow: none !important; }
    }
</style>
@endsection