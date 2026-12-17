<x-layout>
  <div class="container mx-auto pt-24 flex flex-col items-center gap-10">
    <div>
      {{-- prop is not passed to the livewire component because render() method passes $savedBooks once to its blade view component and rerenders only that component when something changes --}}
      <livewire:saved-book-list />
    </div>

    <h1 class="text-center text-4xl">Let's find you <span class="italic text-orange-600  font-bold">next book</span> for reading!</h1>
    <form method="GET" action="/" class="w-full max-w-5xl">
      <input class="bg-gray-100 border-gray-800 border-2 px-4 py-3 rounded-full w-full" type="text" name="search" value="{{ request('search') }}" placeholder="type books title or ISBN..." />
    </form>

    @error('search')
      <p class="text-red-600 text-sm">{{ $message }}</p>
    @enderror

    @if ($searchResults === null)
        <p class="text-red-600">Search is unavailable right now. Please try again later.</p>
    @elseif ($hasSearched && count($searchResults) === 0)
        <p>No books found for "{{ $searchTerm }}".</p>
    @elseif ($hasSearched)
      <x-search-books :books="$searchResults" />
    @endif
  </div>
</x-layout>
