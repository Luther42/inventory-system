<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   public function index(Request $request)
{
    $query = Product::with(['category', 'supplier']);

    // Search by name or SKU
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('stock_keeping_unit', 'like', '%' . $request->search . '%');
        });
    }

    // Filter by category
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // Filter by supplier
    if ($request->filled('supplier_id')) {
        $query->where('supplier_id', $request->supplier_id);
    }

    // Filter by stock status
    if ($request->filled('stock_status')) {
        if ($request->stock_status === 'low') {
            $query->where('quantity', '<=', 5);
        } elseif ($request->stock_status === 'out') {
            $query->where('quantity', 0);
        } elseif ($request->stock_status === 'in') {
            $query->where('quantity', '>', 5);
        }
    }

    $products   = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
    $categories = Category::orderBy('name')->get();
    $suppliers  = Supplier::orderBy('name')->get();

    return view('products.index', compact('products', 'categories', 'suppliers'));
}

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $suppliers  = Supplier::orderBy('name')->get();
        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'        => 'required|exists:categories,category_id',
            'supplier_id'        => 'required|exists:suppliers,supplier_id',
            'name'               => 'required|string|max:200',
            'stock_keeping_unit' => 'required|string|max:100|unique:products,stock_keeping_unit',
            'description'        => 'nullable|string',
            'quantity'           => 'required|integer|min:0',
            'unit_price'         => 'required|numeric|min:0',
        ]);

        $product = Product::create($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'created',
            'table_name' => 'products',
            'record_id'  => $product->product_id,
            'old_values' => null,
            'new_values' => $product->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'supplier', 'stockTransactions']);
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $suppliers  = Supplier::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'        => 'required|exists:categories,category_id',
            'supplier_id'        => 'required|exists:suppliers,supplier_id',
            'name'               => 'required|string|max:200',
            'stock_keeping_unit' => 'required|string|max:100|unique:products,stock_keeping_unit,' . $product->product_id . ',product_id',
            'description'        => 'nullable|string',
            'quantity'           => 'required|integer|min:0',
            'unit_price'         => 'required|numeric|min:0',
        ]);

        $oldValues = $product->toArray();
        $product->update($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'updated',
            'table_name' => 'products',
            'record_id'  => $product->product_id,
            'old_values' => $oldValues,
            'new_values' => $product->fresh()->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Product updated successfully!');
    }

    public function destroy(Request $request, Product $product)
    {
        if ($product->stockTransactions()->count() > 0) {
            return redirect()->route('products.index')
                             ->with('error', 'Cannot delete product with existing transactions!');
        }

        $oldValues = $product->toArray();
        $product->delete();

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'deleted',
            'table_name' => 'products',
            'record_id'  => $product->product_id,
            'old_values' => $oldValues,
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Product deleted successfully!');
    }
}