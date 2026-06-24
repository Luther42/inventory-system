<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
{
    $query = Supplier::query();

    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%')
              ->orWhere('phone', 'like', '%' . $request->search . '%');
        });
    }

    $suppliers = $query->orderBy('created_at', 'desc')
                       ->paginate(10)
                       ->withQueryString();

    return view('suppliers.index', compact('suppliers'));
}

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'nullable|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $supplier = Supplier::create($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'created',
            'table_name' => 'suppliers',
            'record_id'  => $supplier->supplier_id,
            'old_values' => null,
            'new_values' => $supplier->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('suppliers.index')
                         ->with('success', 'Supplier created successfully!');
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'nullable|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $oldValues = $supplier->toArray();
        $supplier->update($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'updated',
            'table_name' => 'suppliers',
            'record_id'  => $supplier->supplier_id,
            'old_values' => $oldValues,
            'new_values' => $supplier->fresh()->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('suppliers.index')
                         ->with('success', 'Supplier updated successfully!');
    }

    public function destroy(Request $request, Supplier $supplier)
    {
        if ($supplier->products()->count() > 0) {
            return redirect()->route('suppliers.index')
                             ->with('error', 'Cannot delete supplier with existing products!');
        }

        $oldValues = $supplier->toArray();
        $supplier->delete();

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'deleted',
            'table_name' => 'suppliers',
            'record_id'  => $supplier->supplier_id,
            'old_values' => $oldValues,
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('suppliers.index')
                         ->with('success', 'Supplier deleted successfully!');
    }
}