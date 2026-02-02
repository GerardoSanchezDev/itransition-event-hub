<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
          {{ session('success') }}
        </div>
      @endif

      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <form method="GET" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

              <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events…"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>

              <div>
                <select name="category"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                  <option value="">All categories</option>
                  @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                      {{ $category->name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium">
                  Search
                </button>

                <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded border text-gray-600 hover:bg-gray-50">
                  Reset
                </a>
              </div>

            </div>
          </form>


          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($events as $event)
              <div class="border rounded-lg p-4 hover:shadow-lg transition">
                <h3 class="font-bold text-lg">{{ $event->title }}</h3>
                <p class="text-sm text-gray-600">
                  {{ $event->registrations_count ?? $event->registrations()->count() }}
                  / {{ $event->max_attendees }} spots filled
                </p>
                <p class="text-gray-600 text-sm">
                  {{ $event->date->format('M d, Y') }} at {{ $event->time }}
                </p>

                <p class="text-gray-600 text-sm">
                  {{ $event->location }}
                </p>

                <div class="flex flex-wrap gap-1 my-2">
                  @foreach ($event->categories as $category)
                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded">
                      {{ $category->name }}
                    </span>
                  @endforeach
                </div>

                {{-- <p class="text-gray-700 truncate">
                  {{ Str::limit($event->description, 100) }}
                </p> --}}

                <div class="mt-4">
                  <a href="{{ route('events.show', $event) }}" class="text-blue-500 hover:underline">
                    View Details
                  </a>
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
