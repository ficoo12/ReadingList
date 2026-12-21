<section id="find-book" class="bg-brand-200">
    <div class="container mx-auto py-10 px-2">
        <div>
            <h1 class="text-center text-5xl mb-8 font-bold">Let's find you <span class="italic text-brand-600">your next</span> read!</h1>
            <div class="search max-w-4xl mx-auto">
                <input class="search-field" type="text" placeholder="Type books title or ISBN..." wire:model.live.debounce.500ms="search" />
                <x-heroicon-o-magnifying-glass
                class="search-icon"
                aria-hidden="true"
                wire:loading.remove
                wire:target="search" />

                <x-heroicon-o-arrow-path
                class="search-icon animate-spin text-brand-500"
                aria-hidden="true"
                wire:loading
                wire:target="search" />
            </div>
        </div>
       <x-flash-message type="success" />
       <x-flash-message type="info" /> 
        @if ($searchResults === null)
        <p class="alert-error text-center mt-10">Search is unavailable right now. Please try again later.</p>
        @elseif (! $hasSearched)
        <p class="alert alert-empty max-w-2xl text-center border-brand-300 border-2 bg-brand-50">Start typing a title or ISBN (at least 3 characters)<br> to search books...</p>
        @elseif ($hasSearched && count($searchResults) === 0)
            <p class="alert-empty">No books found for "{{ $search }}".</p>
        @elseif ($hasSearched)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full mt-6 mx-auto">
                @foreach ($searchResults as $book)
                    <x-search-book-item :book="$book"/>
                @endforeach
            </div>
        @endif
        @if ($hasSearched && ($page > 1 || $hasMorePages))
            <div class="flex justify-center items-center gap-4 mt-6">
                <button class="hover:bg-brand-400 active:bg-brand-600 px-2 py-1 cursor-pointer rounded-md hover:text-white transition-all ease-in-out duration-75 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent disabled:hover:text-inherit disabled:active:bg-transparent" wire:click="goToPreviousPage"
                        wire:loading.class="pointer-events-none opacity-60" @disabled($page === 1)>
                    ←
                </button>
            
                <p class="text-brand-600">Page {{ $page }}</p>
            
                <button class="hover:bg-brand-400 active:bg-brand-600 px-2 py-1 cursor-pointer rounded-md hover:text-white transition-all ease-in-out duration-75 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent disabled:hover:text-inherit disabled:active:bg-transparent" wire:click="goToNextPage"
                        wire:loading.class="pointer-events-none opacity-60" @disabled(! $hasMorePages)>
                    →
                </button>
            </div>
        @endif
    </div>
</section>
