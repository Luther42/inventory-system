<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Inventory System') }} - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-100 dark:bg-gray-900">

<div class="min-h-full">
    {{-- Navigation --}}
    <nav class="bg-white dark:bg-gray-800 shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Left: Logo + Nav Links --}}
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}"
                       class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                        📦 Inventory
                    </a>
                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Dashboard
                        </a>

                        @if(auth()->user()->hasRole('Admin') || auth()->user()->hasRole('Manager'))
                        <a href="{{ route('products.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('products.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Products
                        </a>
                        <a href="{{ route('categories.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('categories.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Categories
                        </a>
                        <a href="{{ route('suppliers.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('suppliers.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Suppliers
                        </a>
                        <a href="{{ route('warehouses.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('warehouses.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Warehouses
                        </a>
                        @endif

                        <a href="{{ route('stock-transactions.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('stock-transactions.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Transactions
                        </a>

                        @if(auth()->user()->hasRole('Admin'))
                        <a href="{{ route('admin.users.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('admin.users.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Users
                        </a>
                        <a href="{{ route('admin.logs.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium
                           {{ request()->routeIs('admin.logs.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                            Audit Logs
                        </a>
                        @endif

                        @if(auth()->user()->hasRole('Admin') || auth()->user()->hasRole('Manager'))
                        <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                        class="px-3 py-2 rounded-md text-sm font-medium
                        {{ request()->routeIs('reports.*') ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
                        Reports ▾
                        </button>
                            <div x-show="open" @click.away="open = false"
                            class="absolute left-0 mt-1 w-48 bg-white dark:bg-gray-700 rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('reports.inventory') }}"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                            📦 Inventory Summary
                            </a>
                            <a href="{{ route('reports.low-stock') }}"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                            ⚠️ Low Stock
                            </a>
                            <a href="{{ route('reports.stock-movement') }}"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                            🔄 Stock Movement
                            </a>
                            </div>
                        </div>
                        @endif
                        
                    </div>
                </div>

                {{-- Right: User dropdown --}}
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        {{ auth()->user()->role->name ?? 'No Role' }}
                    </span>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900">
                            {{ auth()->user()->name }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- Page Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>
</div>

</body>
</html>