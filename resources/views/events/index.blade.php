<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">
        Events
      </h2>

      <a href="{{ route('events.create') }}"
        class="inline-flex items-center gap-2 rounded-md bg-blue-500 px-4 py-2 text-sm font-medium text-white shadow hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
        + New Event
      </a>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">

    <div x-data="{
        open: {{ request()->hasAny(['title', 'location', 'date_from', 'date_to', 'category', 'order_by', 'order_direction'])
            ? 'true'
            : 'false' }}
    }" class="rounded-lg bg-white shadow">
      <button type="button" @click="open = !open" class="flex w-full items-center justify-between px-6 py-4 text-left">
        <div>
          <h3 class="text-sm font-semibold text-gray-900">Filters</h3>
          <p class="text-xs text-gray-500">Search and sort events</p>
        </div>

        <svg class="h-5 w-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <div x-show="open" x-collapse class="border-t px-6 py-6">
        <form action="{{ route('events.index') }}" method="GET" class="space-y-4">
          <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div>
              <label class="block text-sm font-medium text-gray-700">Title</label>
              <input type="text" name="title" value="{{ request('title') }}"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Location</label>
              <input type="text" name="location" value="{{ request('location') }}"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Date from</label>
              <input type="date" name="date_from" value="{{ request('date_from') }}"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Date to</label>
              <input type="date" name="date_to" value="{{ request('date_to') }}"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700">Category</label>
              <select name="category"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Any</option>
                @foreach ($categories as $category)
                  <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>
            </div>


            <div>
              <label class="block text-sm font-medium text-gray-700">Order by</label>
              <select name="order_by"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="date" @selected(request('order_by') === 'date')>Date</option>
                <option value="title" @selected(request('order_by') === 'title')>Title</option>
                <option value="created_at" @selected(request('order_by') === 'created_at')>Created</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Direction</label>
              <select name="order_direction"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="asc" @selected(request('order_direction') === 'asc')>Ascending</option>
                <option value="desc" @selected(request('order_direction') === 'desc')>Descending</option>
              </select>
            </div>
          </div>

          <div class="flex items-center justify-end gap-3">
            <a href="{{ route('events.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
              Reset
            </a>

            <button type="submit"
              class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
              Apply filters
            </button>
          </div>
        </form>
      </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-lg bg-white shadow">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Title</th>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Date</th>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Location</th>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Categories</th>
            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          @foreach ($events as $event)
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 font-medium text-gray-900">
                {{ $event->title }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-600">
                {{ $event->date?->format('M d, Y') }}
                @if ($event->time)
                  <span class="text-xs text-gray-400">· {{ $event->time }}</span>
                @endif
              </td>

              <td class="px-6 py-4 text-sm text-gray-600">
                {{ $event->location }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-600">
                <div class="flex flex-wrap gap-1">
                  @foreach ($event->categories as $category)
                    <span class="rounded bg-gray-100 px-2 py-0.5 text-xs">
                      {{ $category->name }}
                    </span>
                  @endforeach
                </div>
              </td>

              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-3">
                  <a href="{{ route('events.edit', $event) }}"
                    class="text-sm font-medium text-blue-600 hover:underline">
                    Edit
                  </a>

                  <form action="{{ route('events.destroy', $event) }}" method="POST"
                    onsubmit="return confirm('Delete this event?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-red-600 hover:underline">
                      Delete
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="border-t bg-gray-50 px-6 py-4">
        {{ $events->links() }}
      </div>
    </div>
  </div>
</x-app-layout>
