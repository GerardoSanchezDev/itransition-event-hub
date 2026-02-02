<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Edit Event: ') }} {{ $event->title }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        @if ($errors->any())
          <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('events.update', $event) }}" method="POST">
          @csrf
          @method('PUT') <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Event Title</label>
            <input type="text" name="title" value="{{ old('title', $event->title) }}"
              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
              required>
          </div>

          <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea name="description"
              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
              rows="4" required>{{ old('description', $event->description) }}</textarea>
          </div>
          <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">
              Categories
            </label>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
              @foreach ($categories as $category)
                <label class="flex items-center gap-2 rounded border p-2 hover:bg-gray-50">
                  <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" @checked(in_array($category->id, old('categories', $event->categories->pluck('id')->toArray())))>
                  <span class="text-sm text-gray-700">
                    {{ $category->name }}
                  </span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="flex gap-4 mb-4">
            <div class="w-1/2">
              <label class="block text-gray-700 text-sm font-bold mb-2">Date</label>
              <input type="date" name="date" value="{{ old('date', $event->date->format('Y-m-d')) }}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
            <div class="w-1/2">
              <label class="block text-gray-700 text-sm font-bold mb-2">Time</label>
              <input type="time" name="time"
                value="{{ old('time', \Carbon\Carbon::parse($event->time)->format('H:i')) }}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
          </div>

          <div class="flex gap-4 mb-4">
            <div class="w-1/2">
              <label class="block text-gray-700 text-sm font-bold mb-2">Location</label>
              <input type="text" name="location" value="{{ old('location', $event->location) }}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
            <div class="w-1/2">
              <label class="block text-gray-700 text-sm font-bold mb-2">Max Attendees</label>
              <input type="number" name="max_attendees" value="{{ old('max_attendees', $event->max_attendees) }}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <button type="submit"
              class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
              Update Event
            </button>
            <a href="{{ route('events.show', $event) }}" class="text-gray-600 hover:underline text-sm">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>
