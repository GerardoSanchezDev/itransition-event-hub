<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $event->title }}</h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <div class="mb-6">
          <p class="text-gray-500 text-sm">Organized by {{ $event->user->name }}</p>
          <h1 class="text-3xl font-bold mb-4">{{ $event->title }}</h1>

          <div class="flex flex-col gap-2 mb-6 text-gray-700">
            <p><strong>Date:</strong> {{ $event->date->format('F d, Y') }}</p>
            <p><strong>Time:</strong> {{ $event->time }}</p>
            <p><strong>Location:</strong> {{ $event->location }}</p>
            <p><strong>Capacity:</strong> {{ $event->max_attendees }} People</p>
          </div>

          <h3 class="text-xl font-bold mb-2">About this event</h3>
          <p class="text-gray-700 whitespace-pre-line">{{ $event->description }}</p>
          <p class="text-sm text-gray-600">
            {{ $event->registrations()->count() }}
            / {{ $event->max_attendees }} attendees
          </p>
        </div>

        @auth
          @if ($event->isFull())
            <button disabled class="bg-gray-400 text-white px-4 py-2 rounded">
              Event Full
            </button>
          @elseif ($event->registrations->contains(auth()->user()))
            <button disabled class="bg-green-600 text-white px-4 py-2 rounded">
              Registered
            </button>
          @else
            <form method="POST" action="{{ route('events.register', $event) }}">
              @csrf
              <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Register
              </button>
            </form>
          @endif
        @endauth


      </div>
    </div>
  </div>
</x-app-layout>
