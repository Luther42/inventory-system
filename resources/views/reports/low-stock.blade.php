@extends('layouts.app')
@section('title', 'Low Stock Report')
@section('content')

<div class="flex justify-between items-center mb-6 no-print">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Low Stock Report
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            Products requiring attention — Generated {{ now()->format('F d, Y h:i A') }}
        </p>
    </div>
    <button onclick="window.print()"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 
                   rounded-lg text-sm font-medium">
        🖨️ Print Report
    </button>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 
                dark:border-red-800 rounded-lg p-4 text-center">
        <p class="text-xs font-medium text-red-600 uppercase">Out of Stock</p>
        <p class="text-3xl font-bold text-red-600 mt-1">{{ $outOfStock }}</p>
        <p class="text-xs text-red-500 mt-1">Needs immediate restock</p>
    </div>
    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 
                dark:border-yellow-800 rounded-lg p-4 text-center">
        <p class="text-xs font-medium text-yellow-600 uppercase">Low Stock</p>
        <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $lowStock }}</p>
        <p class="text-xs text-yellow-500 mt-1">5 units or fewer remaining</p>
    </div>
</div>

@if($products->isEmpty())
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 
                rounded-lg p-8 text-center">
        <p class="text-2xl mb-2">🎉</p>
        <p class="text-green-700 dark:text-green-400 font-semibold">
            All products are well stocked!
        </p>
        <p class="text-green-600 dark:text-green-500 text-sm mt-1">
            No items below 5 units.
        </p>
    </div>
@else
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        SKU
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Product
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Category
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Supplier
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                        Qty Left
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase no-print">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($products as $product)
                <tr class="{{ $product->quantity == 0
                    ? 'bg-red-50 dark:bg-red-900/10'
                    : 'bg-yellow-50 dark:bg-yellow-900/10' }}">
                    <td class="px-6 py-3 text-xs font-mono text-gray-500">
                        {{ $product->stock_keeping_unit }}
                    </td>
                    <td class="px-6 py-3 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $product->name }}
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-500">
                        {{ $product->category->name ?? '—' }}
                    </td>
                    <td class="px-6 py-3 text-sm text-gray-500">
                        {{ $product->supplier->name ?? '—' }}
                    </td>
                    <td class="px-6 py-3 text-right">
                        <span class="text-lg font-bold
                            {{ $product->quantity == 0 ? 'text-red-600' : 'text-yellow-600' }}">
                            {{ $product->quantity }}
                        </span>
                    </td>
                    <td class="px-6 py-3">
                        @if($product->quantity == 0)
                            <span class="px-2 py-1 bg-red-100 text-red-800 
                                         text-xs rounded-full font-medium">
                                ❌ Out of Stock
                            </span>
                        @else
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 
                                         text-xs rounded-full font-medium">
                                ⚠️ Low Stock
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-3 no-print">
                        <a href="{{ route('stock-transactions.create') }}"
                           class="text-indigo-600 hover:underline text-sm">
                            + Restock
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<style>
    @media print {
        .no-print { display: none !important; }
        nav { display: none !important; }
        body { background: white !important; }
        .shadow { box-shadow: none !important; }
    }
</style>
@endsection