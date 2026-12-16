<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
      <nav class="bg-orange-400 px-4 py-4">
        <div>
          <p class="italic text-xl"><span class="font-bold">Reading</span> List</p>
        </div>
      </nav>
      <div class="container mx-auto pt-24 flex flex-col items-center gap-10">
        <h1 class="text-center text-4xl">Let's find you <span class="italic text-orange-600  font-bold">next book</span> for reading!</h1>
        <form method="GET" action="{{ route('books.index') }}" class="w-full max-w-5xl">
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
                            <div class="bg-gray-200 aspect-[2/3] flex items-center justify-center">No cover</div>
                        @endif
                        <h3 class="font-bold">{{ $book['title'] }}</h3>
                        <p class="text-sm text-gray-600">{{ $book['authors'] }}</p>
                        <button class="absolute top-2 left-2 bg-gray-500 hover:bg-gray-400 text-white px-2 py-1 rounded-md hover:cursor-pointer">Save</button>
                    </div>
                @endforeach
            </div>
        @endif
      </div>
      <footer class="w-full bg-orange-800 text-white py-3 mt-10">
        <p class="text-center">Reading list © 2026<p>
      </footer>
    </body>
</html>
