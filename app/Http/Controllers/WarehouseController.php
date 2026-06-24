<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
{
    $query = Warehouse::query();

    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('address', 'like', '%' . $request->search . '%');
        });
    }

    $warehouses = $query->orderBy('created_at', 'desc')
                        ->paginate(10)
                        ->withQueryString();

    return view('warehouses.index', compact('warehouses'));
}

    public function create()
    {
        return view('warehouses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100|unique:warehouses,name',
            'address' => 'nullable|string',
        ]);

        $warehouse = Warehouse::create($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'created',
            'table_name' => 'warehouses',
            'record_id'  => $warehouse->warehouse_id,
            'old_values' => null,
            'new_values' => $warehouse->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('warehouses.index')
                         ->with('success', 'Warehouse created successfully!');
    }

    public function show(Warehouse $warehouse)
    {
        return view('warehouses.show', compact('warehouse'));
    }

    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100|unique:warehouses,name,' . $warehouse->warehouse_id . ',warehouse_id',
            'address' => 'nullable|string',
        ]);

        $oldValues = $warehouse->toArray();
        $warehouse->update($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'updated',
            'table_name' => 'warehouses',
            'record_id'  => $warehouse->warehouse_id,
            'old_values' => $oldValues,
            'new_values' => $warehouse->fresh()->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('warehouses.index')
                         ->with('success', 'Warehouse updated successfully!');
    }

    public function destroy(Request $request, Warehouse $warehouse)
    {
        if ($warehouse->stockTransactions()->count() > 0) {
            return redirect()->route('warehouses.index')
                             ->with('error', 'Cannot delete warehouse with existing transactions!');
        }

        $oldValues = $warehouse->toArray();
        $warehouse->delete();

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'deleted',
            'table_name' => 'warehouses',
            'record_id'  => $warehouse->warehouse_id,
            'old_values' => $oldValues,
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('warehouses.index')
                         ->with('success', 'Warehouse deleted successfully!');
    }
}