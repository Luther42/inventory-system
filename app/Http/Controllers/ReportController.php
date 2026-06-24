<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Report 1: Inventory Summary
    public function inventory(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->where('quantity', '<=', 5)->where('quantity', '>', 0);
            } elseif ($request->stock_status === 'out') {
                $query->where('quantity', 0);
            } elseif ($request->stock_status === 'in') {
                $query->where('quantity', '>', 5);
            }
        }

        $products = $query->orderBy('name')->get();

        // Calculate totals
        $totalItems      = $products->count();
        $totalQuantity   = $products->sum('quantity');
        $totalValue      = $products->sum(function($p) {
            return $p->quantity * $p->unit_price;
        });
        $lowStockCount   = $products->where('quantity', '<=', 5)
                                    ->where('quantity', '>', 0)->count();
        $outOfStockCount = $products->where('quantity', 0)->count();

        $categories = Category::orderBy('name')->get();

        return view('reports.inventory', compact(
            'products', 'categories',
            'totalItems', 'totalQuantity', 'totalValue',
            'lowStockCount', 'outOfStockCount'
        ));
    }

    // Report 2: Low Stock Report
    public function lowStock()
    {
        $products = Product::with(['category', 'supplier'])
                           ->where('quantity', '<=', 5)
                           ->orderBy('quantity', 'asc')
                           ->get();

        $outOfStock = $products->where('quantity', 0)->count();
        $lowStock   = $products->where('quantity', '>', 0)->count();

        return view('reports.low-stock', compact('products', 'outOfStock', 'lowStock'));
    }

    // Report 3: Stock Movement Report
    public function stockMovement(Request $request)
    {
        // Default to current month
        $dateFrom = $request->filled('date_from')
            ? $request->date_from
            : now()->startOfMonth()->format('Y-m-d');

        $dateTo = $request->filled('date_to')
            ? $request->date_to
            : now()->format('Y-m-d');

        // Daily summary
        $movements = DB::table('stock_transactions')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(CASE WHEN type = "IN" THEN quantity ELSE 0 END) as total_in'),
                DB::raw('SUM(CASE WHEN type = "OUT" THEN quantity ELSE 0 END) as total_out'),
                DB::raw('SUM(CASE WHEN type = "ADJUSTMENT" THEN quantity ELSE 0 END) as total_adjustment'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();

        // Overall totals for the period
        $totalIn         = $movements->sum('total_in');
        $totalOut        = $movements->sum('total_out');
        $totalAdjustment = $movements->sum('total_adjustment');
        $totalTx         = $movements->sum('transaction_count');

        // Top 5 most moved products in period
        $topProducts = DB::table('stock_transactions')
            ->join('products', 'stock_transactions.product_id', '=', 'products.product_id')
            ->select(
                'products.name',
                'products.stock_keeping_unit',
                DB::raw('SUM(stock_transactions.quantity) as total_moved'),
                DB::raw('COUNT(*) as tx_count')
            )
            ->whereDate('stock_transactions.created_at', '>=', $dateFrom)
            ->whereDate('stock_transactions.created_at', '<=', $dateTo)
            ->groupBy('products.product_id', 'products.name', 'products.stock_keeping_unit')
            ->orderBy('total_moved', 'desc')
            ->limit(5)
            ->get();

        return view('reports.stock-movement', compact(
            'movements', 'dateFrom', 'dateTo',
            'totalIn', 'totalOut', 'totalAdjustment', 'totalTx',
            'topProducts'
        ));
    }
}