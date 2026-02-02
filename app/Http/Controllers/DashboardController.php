<?php

namespace App\Http\Controllers;

use App\Models\Event;
    use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search'     => ['nullable', 'string', 'max:255'],
            'category'   => ['nullable', 'exists:categories,id'],
            'per_page'   => ['nullable', 'integer', 'min:6', 'max:24'],
        ]);

        $query = Event::query()
            ->with('categories')
            ->orderBy('date', 'asc');

        if (!empty($validated['search'])) {
            $query->where(function ($q) use ($validated) {
                $q->where('title', 'like', '%' . $validated['search'] . '%')
                ->orWhere('description', 'like', '%' . $validated['search'] . '%')
                ->orWhere('location', 'like', '%' . $validated['search'] . '%');
            });
        }

        if (!empty($validated['category'])) {
            $query->whereHas('categories', function ($q) use ($validated) {
                $q->where('categories.id', $validated['category']);
            });
        }

        $events = $query
            ->paginate($validated['per_page'] ?? 9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('dashboard', compact('events', 'categories'));
    }

}
