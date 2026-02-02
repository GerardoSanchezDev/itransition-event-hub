<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">
        Categories
      </h2>

      <a href="{{ route('categories.create') }}"
        class="inline-flex items-center gap-2 rounded-md bg-blue-500 px-4 py-2 text-sm font-medium text-white shadow hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
        + New Category
      </a>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">

    {{-- Filters --}}
    <div x-data="{
        open: {{ request()->hasAny(['name', 'slug', 'order_by', 'order_direction']) ? 'true' : 'false' }}
    }" class="rounded-lg bg-white shadow">
      {{-- Header --}}
      <button type="button" @click="open = !open" class="flex w-full items-center justify-between px-6 py-4 text-left">
        <div>
          <h3 class="text-sm font-semibold text-gray-900">Filters</h3>
          <p class="text-xs text-gray-500">Search and sort categories</p>
        </div>

        <svg class="h-5 w-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      {{-- Content --}}
      <div x-show="open" x-collapse class="border-t px-6 py-6">
        <form action="{{ route('categories.index') }}" method="GET" class="space-y-4">
          <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Name</label>
              <input type="text" name="name" value="{{ request('name') }}"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Slug</label>
              <input type="text" name="slug" value="{{ request('slug') }}"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Order by</label>
              <select name="order_by"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="name" @selected(request('order_by') === 'name')>Name</option>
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
            <a href="{{ route('categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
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
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
              Name
            </th>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
              Slug
            </th>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
              Created
            </th>
            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
              Actions
            </th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          @foreach ($categories as $category)
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4">
                {{ $category->name }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-600">
                {{ $category->slug }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-600">
                {{ $category->created_at->format('M d, Y') }}
              </td>

              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-3">
                  <a href="{{ route('categories.edit', $category) }}"
                    class="text-sm font-medium text-blue-600 hover:underline">
                    Edit
                  </a>

                  <form action="{{ route('categories.destroy', $category) }}" method="POST"
                    onsubmit="return confirm('Delete this category?')">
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
        {{ $categories->links() }}
      </div>
    </div>
  </div>
</x-app-layout>
