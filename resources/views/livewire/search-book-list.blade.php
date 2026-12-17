<div>
    <h1 class="text-center text-4xl">Let's find you <span class="italic text-orange-600  font-bold">next book</span> for reading!</h1>
    <input class="bg-gray-100 border-gray-800 border-2 px-4 py-3 rounded-full w-full" type="text" placeholder="type books title or ISBN..." wire:model.live.debounce.300ms="search"/>
    @if (session('success'))
    <p class="text-green-700">{{ session('success') }}</p>
    @endif
    @if (session('info'))
        <p class="text-gray-600">{{ session('info') }}</p>
    @endif
    @if ($searchResults === null)
    <p class="text-red-600">Search is unavailable right now. Please try again later.</p>
    @elseif ($hasSearched && count($searchResults) === 0)
        <p>No books found for "{{ $search }}".</p>
    @elseif ($hasSearched)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl">
            @foreach ($searchResults as $book)
                <div wire:key="{{ $book['key'] }}" class="relative">
                    @if ($book['cover_url'])
                    <img src="{{ $book['cover_url'] }}" alt="{{ $book['title'] }}" loading="lazy">
                    @else
                        <div class="bg-gray-200 aspect-2/3 flex items-center justify-center">No cover</div>
                    @endif
                    <h3 class="font-bold">{{ $book['title'] }}</h3>
                    <p class="text-sm text-gray-600">{{ $book['authors'] }}</p>
                    <button wire:click="save('{{ $book['key'] }}')" class="absolute top-2 left-2 bg-gray-500 hover:bg-gray-400 text-white px-2 py-1 rounded-md hover:cursor-pointer">Save</button>
                </div>
            @endforeach
        </div>
    @endif
</div>
