@extends('layouts.app')
@section('title', 'Product — ' . $product->name)
@section('content')

<div class="max-w-2xl">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('products.index') }}" 
           class="text-gray-500 hover:text-gray-700 dark:text-gray-400">← Back</a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Product Details
        </h1>
    </div>

    {{-- Product Info Card --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase">Name</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                    {{ $product->name }}
                </p>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase">SKU</p>
                <p class="text-sm font-mono font-semibold text-indigo-600 mt-1">
                    {{ $product->stock_keeping_unit }}
                </p>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase">Category</p>
                <p class="text-sm text-gray-900 dark:text-white mt-1">
                    {{ $product->category->name ?? '—' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase">Supplier</p>
                <p class="text-sm text-gray-900 dark:text-white mt-1">
                    {{ $product->supplier->name ?? '—' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase">Quantity</p>
                <p class="text-sm mt-1">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $product->quantity == 0 ? 'bg-red-100 text-red-800' :
                           ($product->quantity <= 5 ? 'bg-yellow-100 text-yellow-800' :
                           'bg-green-100 text-green-800') }}">
                        {{ $product->quantity }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase">Unit Price</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                    ₱{{ number_format($product->unit_price, 2) }}
                </p>
            </div>
            @if($product->description)
            <div class="col-span-2">
                <p class="text-xs font-medium text-gray-500 uppercase">Description</p>
                <p class="text-sm text-gray-900 dark:text-white mt-1">
                    {{ $product->description }}
                </p>
            </div>
            @endif
        </div>
    </div>

    {{-- Barcode Card --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6" id="barcode-card">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                Product Barcode
            </h2>
            <button onclick="printBarcode()"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 
                           rounded-lg text-sm font-medium flex items-center gap-2">
                🖨️ Print Label
            </button>
        </div>

        {{-- Barcode Display --}}
        <div class="flex flex-col items-center py-6 bg-white rounded-lg border 
                    border-gray-200 dark:border-gray-600" id="printable-label">
            <p class="text-sm font-semibold text-gray-900 mb-2">
                {{ $product->name }}
            </p>
            <svg id="barcode"></svg>
            <p class="text-xs text-gray-500 mt-2 font-mono">
                {{ $product->stock_keeping_unit }}
            </p>
            <p class="text-xs text-gray-400 mt-1">
                ₱{{ number_format($product->unit_price, 2) }}
            </p>
        </div>

        <p class="text-xs text-gray-400 dark:text-gray-500 mt-3 text-center">
            This barcode encodes the SKU: 
            <span class="font-mono font-medium">{{ $product->stock_keeping_unit }}</span>
        </p>
    </div>

    {{-- Action Buttons --}}
    <div class="flex gap-3 mt-6">
        <a href="{{ route('products.edit', $product->product_id) }}"
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-medium">
            Edit Product
        </a>
        <a href="{{ route('products.index') }}"
           class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600
                  text-gray-700 dark:text-gray-300 px-6 py-2 rounded-lg text-sm font-medium">
            Back to Products
        </a>
    </div>
</div>

{{-- JsBarcode Library --}}
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

<script>
    // Generate the barcode when page loads
    document.addEventListener('DOMContentLoaded', function() {
        JsBarcode("#barcode", "{{ $product->stock_keeping_unit }}", {
            format: "CODE128",      // most universal barcode format
            width: 2,               // bar width in pixels
            height: 80,             // barcode height
            displayValue: false,    // we show SKU text manually below
            margin: 10,
            lineColor: "#000000",
            background: "#ffffff",
        });
    });

    // Print just the label
    function printBarcode() {
        const label = document.getElementById('printable-label').innerHTML;
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Product Label - {{ $product->stock_keeping_unit }}</title>
                <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"><\/script>
                <style>
                    body {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                        margin: 0;
                        font-family: sans-serif;
                    }
                    .label {
                        border: 2px solid #000;
                        padding: 20px;
                        text-align: center;
                        width: 300px;
                    }
                    .product-name {
                        font-size: 14px;
                        font-weight: bold;
                        margin-bottom: 10px;
                    }
                    .sku {
                        font-size: 11px;
                        font-family: monospace;
                        margin-top: 8px;
                    }
                    .price {
                        font-size: 16px;
                        font-weight: bold;
                        margin-top: 4px;
                    }
                </style>
            </head>
            <body>
                <div class="label">
                    <div class="product-name">{{ $product->name }}</div>
                    <svg id="print-barcode"></svg>
                    <div class="sku">{{ $product->stock_keeping_unit }}</div>
                    <div class="price">₱{{ number_format($product->unit_price, 2) }}</div>
                </div>
                <script>
                    JsBarcode("#print-barcode", "{{ $product->stock_keeping_unit }}", {
                        format: "CODE128",
                        width: 2,
                        height: 80,
                        displayValue: false,
                        margin: 10,
                    });
                    window.onload = function() {
                        window.print();
                        window.close();
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
</script>

@endsection