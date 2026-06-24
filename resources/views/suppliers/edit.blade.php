@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('content')
<div class="max-w-xl">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('suppliers.index') }}" class="text-gray-500 hover:text-gray-700">← Back</a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Supplier</h1>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form method="POST" action="{{ route('suppliers.update', $supplier->supplier_id) }}">
            @csrf @method('PUT')
            @foreach([['name','Name',true,'text'],['email','Email',false,'email'],['phone','Phone',false,'text']] as [$field,$label,$req,$type])
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    {{ $label }} @if($req)<span class="text-red-500">*</span>@endif
                </label>
                <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $supplier->$field) }}"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                @error($field)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            @endforeach
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Address</label>
                <textarea name="address" rows="3" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">{{ old('address', $supplier->address) }}</textarea>
                @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-medium">Update Supplier</button>
                <a href="{{ route('suppliers.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection