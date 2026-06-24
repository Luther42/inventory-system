<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
{
    $query = Category::query();

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('description', 'like', '%' . $request->search . '%');
    }

    $categories = $query->orderBy('created_at', 'desc')
                        ->paginate(10)
                        ->withQueryString();

    return view('categories.index', compact('categories'));
}

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($validated);

        // Log the activity
        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'created',
            'table_name' => 'categories',
            'record_id'  => $category->category_id,
            'old_values' => null,
            'new_values' => $category->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Category created successfully!');
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name,' . $category->category_id . ',category_id',
            'description' => 'nullable|string',
        ]);

        $oldValues = $category->toArray();
        $category->update($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'updated',
            'table_name' => 'categories',
            'record_id'  => $category->category_id,
            'old_values' => $oldValues,
            'new_values' => $category->fresh()->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Category updated successfully!');
    }

    public function destroy(Request $request, Category $category)
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()->route('categories.index')
                             ->with('error', 'Cannot delete category with existing products!');
        }

        $oldValues = $category->toArray();
        $category->delete();

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'deleted',
            'table_name' => 'categories',
            'record_id'  => $category->category_id,
            'old_values' => $oldValues,
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Category deleted successfully!');
    }
}