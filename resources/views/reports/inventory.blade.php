@extends('layouts.app')
@section('title', 'Inventory Report')
@section('content')

<div class="flex justify-between items-center mb-6 no-print">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Inventory Summary Report
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            Generated on {{ now()->format('F d, Y h:i A') }}
        </p>
    </div>
    <button onclick="window.print()"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 
                   rounded-lg text-sm font-medium">
        🖨️ Print Report
    </button>
</div>

{{-- Filters --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6 no-print">
    <form method="GET" action="{{ route('reports.inventory') }}" 
          class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Category</label>
            <select name="category_id"
                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 
                           text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->category_id }}"
                            {{ request('category_id') == $category->category_id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Stock Status</label>
            <select name="stock_status"
                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 
                           text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                <option value="">All</option>
                <option value="in"  {{ request('stock_status') === 'in'  ? 'selected' : '' }}>
                    In Stock
                </option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>
                    Low Stock
                </option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>
                    Out of Stock
                </option>
            </select>
        </div>
        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 
                       rounded-lg text-sm font-medium">
            Filter
        </button>
        <a href="{{ route('reports.inventory') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 
                  rounded-lg text-sm font-medium">
            Reset
        </a>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-gray-500 uppercase">Total Products</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
            {{ $totalItems }}
        </p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-gray-500 uppercase">Total Units</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
            {{ number_format($totalQuantity) }}
        </p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-gray-500 uppercase">Total Value</p>
        <p class="text-2xl font-bold text-indigo-600 mt-1">
            ₱{{ number_format($totalValue, 2) }}
        </p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-gray-500 uppercase">Low Stock</p>
        <p class="text-2xl font-bold text-yellow-600 mt-1">
            {{ $lowStockCount }}
        </p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center">
        <p class="text-xs text-gray-500 uppercase">Out of Stock</p>
        <p class="text-2xl font-bold text-red-600 mt-1">
            {{ $outOfStockCount }}
        </p>
    </div>
</div>

{{-- Products Table --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    SKU
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    Product Name
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    Category
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    Supplier
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                    Qty
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                    Unit Price
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                    Total Value
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase no-print">
                    Status
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700
                {{ $product->quantity == 0 ? 'bg-red-50 dark:bg-red-900/10' :
                   ($product->quantity <= 5 ? 'bg-yellow-50 dark:bg-yellow-900/10' : '') }}">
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
                <td class="px-6 py-3 text-sm text-right font-medium
                    {{ $product->quantity == 0 ? 'text-red-600' :
                       ($product->quantity <= 5 ? 'text-yellow-600' : 'text-gray-900 dark:text-white') }}">
                    {{ $product->quantity }}
                </td>
                <td class="px-6 py-3 text-sm text-right text-gray-900 dark:text-white">
                    ₱{{ number_format($product->unit_price, 2) }}
                </td>
                <td class="px-6 py-3 text-sm text-right font-medium text-gray-900 dark:text-white">
                    ₱{{ number_format($product->quantity * $product->unit_price, 2) }}
                </td>
                <td class="px-6 py-3 text-sm no-print">
                    @if($product->quantity == 0)
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">
                            Out of Stock
                        </span>
                    @elseif($product->quantity <= 5)
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">
                            Low Stock
                        </span>
                    @else
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                            In Stock
                        </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                    No products found.
                </td>
            </tr>
            @endforelse
        </tbody>
        {{-- Totals Footer --}}
        <tfoot class="bg-gray-50 dark:bg-gray-700 border-t-2 border-gray-300 dark:border-gray-600">
            <tr>
                <td colspan="4" class="px-6 py-3 text-sm font-bold text-gray-900 dark:text-white">
                    TOTAL
                </td>
                <td class="px-6 py-3 text-sm font-bold text-right text-gray-900 dark:text-white">
                    {{ number_format($totalQuantity) }}
                </td>
                <td class="px-6 py-3"></td>
                <td class="px-6 py-3 text-sm font-bold text-right text-indigo-600">
                    ₱{{ number_format($totalValue, 2) }}
                </td>
                <td class="no-print"></td>
            </tr>
        </tfoot>
    </table>
</div>

{{-- Print Styles --}}
<style>
    @media print {
        .no-print { display: none !important; }
        nav { display: none !important; }
        body { background: white !important; }
        .shadow { box-shadow: none !important; }
        .dark\:bg-gray-800 { background: white !important; }
        .dark\:text-white { color: black !important; }
    }
</style>
@endsection