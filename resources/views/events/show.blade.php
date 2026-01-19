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
        </div>

        @if (Auth::id() === $event->user_id)
          <div class="flex gap-4 pt-4 border-t">
            <a href="{{ route('events.edit', $event) }}"
              class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
            <form action="{{ route('events.destroy', $event) }}" method="POST"
              onsubmit="return confirm('Are you sure?');">
              @csrf
              @method('DELETE')
              <button type="submit"
                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">Delete</button>
            </form>
          </div>
        @endif

      </div>
    </div>
  </div>
</x-app-layout>
