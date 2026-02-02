<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventRegistrationController extends Controller
{

    public function index(Request $request)
    {
        $events = $request->user()
            ->registeredEvents()
            ->with('categories')
            ->orderBy('date')
            ->paginate(9);

        return view('events.registered', compact('events'));
    }

    public function store(Event $event, Request $request)
    {
        $user = $request->user();

        if ($event->isFull()) {
            return back()->withErrors([
                'registration' => 'This event is already full.'
            ]);
        }

        if ($event->registrations()->where('user_id', $user->id)->exists()) {
            return back()->withErrors([
                'registration' => 'You are already registered for this event.'
            ]);
        }

        DB::transaction(function () use ($event, $user) {
            $event->lockForUpdate();

            if ($event->isFull()) {
                abort(409, 'Event is full');
            }

            $event->registrations()->attach($user->id);
        });

        return back()->with('success', 'You have successfully registered for this event.');
    }
}
