<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      My Registered Events
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      @if ($events->count() === 0)
        <div class="bg-white p-6 rounded shadow text-gray-600">
          You have not registered for any events yet.
        </div>
      @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          @foreach ($events as $event)
            <div class="border rounded-lg p-4 hover:shadow-lg transition bg-white">
              <h3 class="font-bold text-lg">{{ $event->title }}</h3>

              <p class="text-gray-600 text-sm">
                {{ $event->date->format('M d, Y') }} at {{ $event->time }}
              </p>

              <p class="text-gray-600 text-sm mb-2">
                {{ $event->location }}
              </p>

              {{-- Categories --}}
              <div class="flex flex-wrap gap-2 mb-2">
                @foreach ($event->categories as $category)
                  <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">
                    {{ $category->name }}
                  </span>
                @endforeach
              </div>

              <p class="text-gray-700 text-sm">
                {{ Str::limit($event->description, 100) }}
              </p>

              <div class="mt-4 flex justify-between items-center">
                <a href="{{ route('events.show', $event) }}" class="text-blue-500 hover:underline text-sm">
                  View details
                </a>

                <span class="text-xs text-gray-500">
                  Registered
                </span>
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-6">
          {{ $events->links() }}
        </div>
      @endif

    </div>
  </div>
</x-app-layout>
