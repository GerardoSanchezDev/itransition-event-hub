<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Event</h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <form action="{{ route('events.store') }}" method="POST">
          @csrf

          <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Event Title</label>
            <input type="text" name="title"
              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
              required>
          </div>

          <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea name="description"
              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
              rows="4" required></textarea>
          </div>
          <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">
              Categories
            </label>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
              @foreach ($categories as $category)
                <label class="flex items-center gap-2 rounded border p-2 hover:bg-gray-50">
                  <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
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
              <input type="date" name="date"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
            <div class="w-1/2">
              <label class="block text-gray-700 text-sm font-bold mb-2">Time</label>
              <input type="time" name="time"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
          </div>

          <div class="flex gap-4 mb-4">
            <div class="w-1/2">
              <label class="block text-gray-700 text-sm font-bold mb-2">Location</label>
              <input type="text" name="location"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
            <div class="w-1/2">
              <label class="block text-gray-700 text-sm font-bold mb-2">Max Attendees</label>
              <input type="number" name="max_attendees"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
          </div>

          <button type="submit" class="bg-blue-500 hover:bg-blue-700 font-bold py-2 px-4 rounded">
            Save Event
          </button>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>
