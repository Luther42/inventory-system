@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
        Welcome back, {{ auth()->user()->name }}! 👋
    </h1>
    <p class="text-gray-500 dark:text-gray-400 mt-1">
        You are logged in as <span class="font-medium text-indigo-600">{{ auth()->user()->role->name }}</span>
    </p>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @if(auth()->user()->hasRole('Admin') || auth()->user()->hasRole('Manager'))
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Products</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ \App\Models\Product::count() }}
                </p>
            </div>
            <div class="text-4xl">📦</div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Categories</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ \App\Models\Category::count() }}
                </p>
            </div>
            <div class="text-4xl">🗂️</div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Suppliers</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ \App\Models\Supplier::count() }}
                </p>
            </div>
            <div class="text-4xl">🏭</div>
        </div>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Transactions</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ \App\Models\StockTransaction::count() }}
                </p>
            </div>
            <div class="text-4xl">🔄</div>
        </div>
    </div>
</div>

{{-- Recent Transactions --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Transactions</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse(\App\Models\StockTransaction::with(['product','user'])->latest('created_at')->take(5)->get() as $tx)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                        {{ $tx->product->name ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            {{ $tx->type === 'IN' ? 'bg-green-100 text-green-800' : ($tx->type === 'OUT' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ $tx->type }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $tx->quantity }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $tx->user->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $tx->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No transactions yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection