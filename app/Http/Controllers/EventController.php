<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $validated = $request->validate([
            'title'            => ['nullable', 'string', 'max:255'],
            'location'         => ['nullable', 'string', 'max:255'],
            'date_from'        => ['nullable', 'date'],
            'date_to'          => ['nullable', 'date', 'after_or_equal:date_from'],
            'order_by'         => ['nullable', 'in:title,date,created_at'],
            'order_direction'  => ['nullable', 'in:asc,desc'],
            'per_page'         => ['nullable', 'integer', 'min:5', 'max:100'],
        ]);

        $query = Event::query()
            ->with('categories');

        $query
            ->when($validated['title'] ?? null, fn ($q, $v) =>
                $q->where('title', 'like', "%{$v}%")
            )
            ->when($validated['location'] ?? null, fn ($q, $v) =>
                $q->where('location', 'like', "%{$v}%")
            )
            ->when($validated['date_from'] ?? null, fn ($q, $v) =>
                $q->whereDate('date', '>=', $v)
            )
            ->when($validated['date_to'] ?? null, fn ($q, $v) =>
                $q->whereDate('date', '<=', $v)
            );

        $query->orderBy(
            $validated['order_by'] ?? 'date',
            $validated['order_direction'] ?? 'asc'
        );
        $query->where('user_id', Auth::id());

        $events = $query
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();
        
        $categories = Category::all();
        view()->share('categories', $categories);

        return view('events.index', compact('events', 'categories'));
    }


    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'date'           => ['required', 'date'],
            'time'           => ['required', 'date_format:H:i'],
            'location'       => ['required', 'string', 'max:255'],
            'max_attendees'  => ['required', 'integer', 'min:1'],
            'categories'     => ['required', 'array', 'min:1'],
            'categories.*'   => ['exists:categories,id'],
        ]);

        $event = $request->user()->events()->create(
            collect($validated)->except('categories')->all()
        );

        $event->categories()->sync($validated['categories']);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event created successfully!');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {

        if ($event->user_id !== Auth::id()) {
            return redirect()->route('events.index');
        }

        $this->authorize('update', $event);

        $categories = Category::orderBy('name')->get();

        return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'date'           => ['required', 'date'],
            'time'           => ['required', 'date_format:H:i'],
            'location'       => ['required', 'string', 'max:255'],
            'max_attendees'  => ['required', 'integer', 'min:1'],
            'categories'     => ['required', 'array', 'min:1'],
            'categories.*'   => ['exists:categories,id'],
        ]);

        $event->update(
            collect($validated)->except('categories')->all()
        );

        $event->categories()->sync($validated['categories']);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event updated successfully!');
    }


    public function destroy(Event $event)
    {

        if ($event->user_id !== Auth::id()) {
            return redirect()->route('events.index');
        }

        $this->authorize('delete', $event);
        
        $event->categories()->detach();

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }
}
