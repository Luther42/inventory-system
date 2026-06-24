@extends('layouts.app')
@section('title', 'Products')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Products</h1>
    <a href="{{ route('products.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
        + New Product
    </a>
</div>

{{-- Search and Filter --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap gap-3 items-end">
        
        {{-- Search --}}
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                Search
            </label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by name or SKU..."
                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>

        {{-- Category Filter --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                Category
            </label>
            <select name="category_id"
                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                           focus:ring-2 focus:ring-indigo-500">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->category_id }}"
                            {{ request('category_id') == $category->category_id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Supplier Filter --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                Supplier
            </label>
            <select name="supplier_id"
                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                           focus:ring-2 focus:ring-indigo-500">
                <option value="">All Suppliers</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->supplier_id }}"
                            {{ request('supplier_id') == $supplier->supplier_id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Stock Status Filter --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                Stock Status
            </label>
            <select name="stock_status"
                    class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                           focus:ring-2 focus:ring-indigo-500">
                <option value="">All Stock</option>
                <option value="in"  {{ request('stock_status') === 'in'  ? 'selected' : '' }}>In Stock (>5)</option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock (≤5)</option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-2">
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Filter
            </button>
            <a href="{{ route('products.index') }}"
               class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600
                      text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg text-sm font-medium">
                Reset
            </a>
        </div>
    </form>

    {{-- Active filter indicators --}}
    @if(request()->hasAny(['search', 'category_id', 'supplier_id', 'stock_status']))
    <div class="mt-3 flex flex-wrap gap-2 items-center">
        <span class="text-xs text-gray-500">Active filters:</span>
        @if(request('search'))
            <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full">
                Search: "{{ request('search') }}"
            </span>
        @endif
        @if(request('category_id'))
            <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full">
                Category: {{ $categories->find(request('category_id'))->name ?? '' }}
            </span>
        @endif
        @if(request('supplier_id'))
            <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full">
                Supplier: {{ $suppliers->find(request('supplier_id'))->name ?? '' }}
            </span>
        @endif
        @if(request('stock_status'))
            <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full">
                Stock: {{ request('stock_status') }}
            </span>
        @endif
    </div>
    @endif
</div>

{{-- Results count --}}
<div class="mb-3 text-sm text-gray-500 dark:text-gray-400">
    Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
    of {{ $products->total() }} products
</div>

{{-- Table --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-6 py-4 text-xs font-mono text-gray-500">
                    {{ $product->stock_keeping_unit }}
                </td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                    {{ $product->name }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $product->category->name ?? '—' }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $product->supplier->name ?? '—' }}
                </td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $product->quantity == 0 ? 'bg-red-100 text-red-800' :
                           ($product->quantity <= 5 ? 'bg-yellow-100 text-yellow-800' :
                           'bg-green-100 text-green-800') }}">
                        {{ $product->quantity }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                    ₱{{ number_format($product->unit_price, 2) }}
                </td>

                {{-- Actions --}}
                <td class="px-6 py-4 text-sm flex gap-2">
                <a href="{{ route('products.show', $product->product_id) }}"
                class="text-green-600 hover:underline">View</a>
                <a href="{{ route('products.edit', $product->product_id) }}"
                class="text-indigo-600 hover:underline">Edit</a>
                <form method="POST"
                action="{{ route('products.destroy', $product->product_id) }}"
                onsubmit="return confirm('Delete this product?')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:underline">Delete</button>
                </form>
                </td>
                
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                    @if(request()->hasAny(['search', 'category_id', 'supplier_id', 'stock_status']))
                        No products match your search criteria.
                        <a href="{{ route('products.index') }}" class="text-indigo-600 hover:underline ml-1">
                            Clear filters
                        </a>
                    @else
                        No products found.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        {{ $products->links() }}
    </div>
</div>
@endsection