@props(['books'])

<div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl">
  @foreach ($books as $book)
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