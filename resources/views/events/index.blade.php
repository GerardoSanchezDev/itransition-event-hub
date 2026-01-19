<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Local Events') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
          {{ session('success') }}
        </div>
      @endif

      <div class="flex justify-end mb-4">
        <a href="{{ route('events.create') }}"
          class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
          Create New Event
        </a>
      </div>

      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($events as $event)
              <div class="border rounded-lg p-4 hover:shadow-lg transition">
                <h3 class="font-bold text-lg">{{ $event->title }}</h3>
                <p class="text-gray-600 text-sm">{{ $event->date->format('M d, Y') }} at {{ $event->time }}</p>
                <p class="text-gray-600 text-sm mb-2">{{ $event->location }}</p>
                <p class="text-gray-700 truncate">{{ Str::limit($event->description, 100) }}</p>
                <div class="mt-4">
                  <a href="{{ route('events.show', $event) }}" class="text-blue-500 hover:underline">View Details</a>
                </div>
              </div>
            @endforeach
          </div>

          <div class="mt-4">
            {{ $events->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
