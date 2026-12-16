<x-layout>
  <div class="container mx-auto pt-24 flex flex-col items-center gap-10">
    <div>
      <h2 class="text-xl font-bold mb-4">My reading list</h2>
      @if(session('success'))
        <p class="text-green-700 mb-4">{{ session('success') }}</p>
      @endif
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl">
      @forelse ($savedBooks as $savedBook)
          <div class="relative">
            @if ($savedBook->cover_url)
                <img src="{{ $savedBook->cover_url }}" alt="{{ $savedBook->title }}" loading="lazy">
            @else
                <div class="bg-gray-200 aspect-2/3 flex items-center justify-center">No cover</div>
            @endif
            <h3 class="font-bold">{{ $savedBook->title }}</h3>
            <p class="text-sm text-gray-600">{{ $savedBook->authors }}</p>
          </div>
      @empty
        <p class="text-gray-500">No saved books yet!</p>
      @endforelse
    </div>
    </div>
    <h1 class="text-center text-4xl">Let's find you <span class="italic text-orange-600  font-bold">next book</span> for reading!</h1>
    <form method="GET" action="/" class="w-full max-w-5xl">
      <input class="bg-gray-100 border-gray-800 border-2 px-4 py-3 rounded-full w-full" type="text" name="search" value="{{ request('search') }}" placeholder="type books title or ISBN..."></input>
    </form>

    @error('search')
      <p class="text-red-600 text-sm">{{ $message }}</p>
    @enderror

    @if ($searchResults === null)
        <p class="text-red-600">Search is unavailable right now. Please try again later.</p>
    @elseif ($hasSearched && count($searchResults) === 0)
        <p>No books found for "{{ $searchTerm }}".</p>
    @elseif ($hasSearched)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl">
            @foreach ($searchResults as $book)
                <div class="relative">
                    @if ($book['cover_url'])
                        <img src="{{ $book['cover_url'] }}" alt="{{ $book['title'] }}" loading="lazy">
                    @else
                        <div class="bg-gray-200 aspect-2/3 flex items-center justify-center">No cover</div>
                    @endif
                    <h3 class="font-bold">{{ $book['title'] }}</h3>
                    <p class="text-sm text-gray-600">{{ $book['authors'] }}</p>
                    <form method="POST" action="/books">
                      {{-- protects app from cross site request forgery --}}
                      @csrf
                      <input type="hidden" name="title" value="{{ $book['title'] }}"/>
                      <input type="hidden" name="author" value="{{ $book['authors'] }}"/>
                      <input type="hidden" name="cover_url" value="{{ $book['cover_url'] }}"/>
                      <button type="submit" class="absolute top-2 left-2 bg-gray-500 hover:bg-gray-400 text-white px-2 py-1 rounded-md hover:cursor-pointer">Save</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
  </div>
</x-layout>
