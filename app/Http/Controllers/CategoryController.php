<?php

namespace App\Http\Controllers;

use App\Models\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {

        $this->authorize('viewAny', Category::class);

        $validated = $request->validate([
            'name'            => ['nullable', 'string', 'max:255'],
            'slug'            => ['nullable', 'string', 'max:255'],
            'order_by'        => ['nullable', 'in:name,created_at'],
            'order_direction' => ['nullable', 'in:asc,desc'],
            'per_page'        => ['nullable', 'integer', 'min:5', 'max:100'],
        ]);

        $query = Category::query();

        if (!empty($validated['name'])) {
            $query->where('name', 'like', '%' . $validated['name'] . '%');
        }

        if (!empty($validated['slug'])) {
            $query->where('slug', 'like', '%' . $validated['slug'] . '%');
        }

        $query->orderBy(
            $validated['order_by'] ?? 'created_at',
            $validated['order_direction'] ?? 'desc'
        );

        $categories = $query
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();

        return view('categories.index', compact('categories'));
    }


    public function create()
    {
        $this->authorize('create', Category::class);
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Category::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        $this->authorize('create', Category::class);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorize('create', Category::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $this->authorize('create', Category::class);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

}
