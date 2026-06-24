<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class StockTransactionController extends Controller
{
    public function index(Request $request)
{
    $query = StockTransaction::with(['product', 'user', 'warehouse']);

    // Search by product name
    if ($request->filled('search')) {
        $query->whereHas('product', function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%');
        });
    }

    // Filter by type
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Filter by warehouse
    if ($request->filled('warehouse_id')) {
        $query->where('warehouse_id', $request->warehouse_id);
    }

    // Filter by date range
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    $transactions = $query->orderBy('created_at', 'desc')
                          ->paginate(10)
                          ->withQueryString();

    $warehouses = \App\Models\Warehouse::orderBy('name')->get();

    return view('stock-transactions.index', compact('transactions', 'warehouses'));
}

    public function create()
    {
        $products   = Product::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();
        return view('stock-transactions.create', compact('products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'   => 'required|exists:products,product_id',
            'warehouse_id' => 'required|exists:warehouses,warehouse_id',
            'type'         => 'required|in:IN,OUT,ADJUSTMENT',
            'quantity'     => 'required|integer|min:1',
            'notes'        => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        // Update product quantity based on transaction type
        $product = Product::find($validated['product_id']);
        if ($validated['type'] === 'IN') {
            $product->increment('quantity', $validated['quantity']);
        } elseif ($validated['type'] === 'OUT') {
            if ($product->quantity < $validated['quantity']) {
                return back()->with('error', 'Insufficient stock!')->withInput();
            }
            $product->decrement('quantity', $validated['quantity']);
        } elseif ($validated['type'] === 'ADJUSTMENT') {
            $product->update(['quantity' => $validated['quantity']]);
        }

        $transaction = StockTransaction::create($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'created',
            'table_name' => 'stock_transactions',
            'record_id'  => $transaction->stock_transaction_id,
            'old_values' => null,
            'new_values' => $transaction->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('stock-transactions.index')
                         ->with('success', 'Stock transaction recorded successfully!');
    }

    public function show(StockTransaction $stockTransaction)
    {
        $stockTransaction->load(['product', 'user', 'warehouse']);
        return view('stock-transactions.show', compact('stockTransaction'));
    }

    // Stock transactions are immutable — no edit/update/delete
    public function create_not_allowed()
    {
        return redirect()->route('stock-transactions.index')
                         ->with('error', 'Stock transactions cannot be modified!');
    }

    public function edit(StockTransaction $stockTransaction)
    {
        return redirect()->route('stock-transactions.index')
                         ->with('error', 'Stock transactions cannot be edited!');
    }

    public function update(Request $request, StockTransaction $stockTransaction)
    {
        return redirect()->route('stock-transactions.index')
                         ->with('error', 'Stock transactions cannot be modified!');
    }

    public function destroy(Request $request, StockTransaction $stockTransaction)
    {
        return redirect()->route('stock-transactions.index')
                         ->with('error', 'Stock transactions cannot be deleted!');
    }
}