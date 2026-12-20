<div>
    <div class="bg-brand-200 py-10 px-5 rounded-lg">
        <h1 class="text-center text-4xl mb-4">Let's find you <span class="italic text-brand-600  font-bold">next book</span> for reading!</h1>
        <div class="search">
            <input class="search-field" type="text" placeholder="Type books title or ISBN..." wire:model.live.debounce.300ms="search" />
            <x-heroicon-o-magnifying-glass
            class="search-icon"
            aria-hidden="true" />
        </div>
    </div>
    @if (session('success'))
        <p class="alert alert-success">{{ session('success') }}</p>
    @endif
    @if (session('info'))
        <p class="alert alert-empty">{{ session('info') }}</p>
    @endif
    @if ($searchResults === null)
    <p class="alert-error">Search is unavailable right now. Please try again later.</p>
    @elseif ($hasSearched && count($searchResults) === 0)
        <p class="alert-empty">No books found for "{{ $search }}".</p>
    @elseif ($hasSearched)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl mt-4">
            @foreach ($searchResults as $book)
                <x-search-book-item :book="$book"/>
            @endforeach
        </div>
    @endif
    @if ($hasSearched && ($page > 1 || $hasMorePages))
        <div class="flex justify-center items-center gap-4 mt-6">
            <button wire:click="goToPreviousPage"
                    wire:loading.attr="disabled" @disabled($page === 1)>
                ← Previous
            </button>
        
            <span>Page {{ $page }}</span>
        
            <button wire:click="goToNextPage"
                    wire:loading.attr="disabled" @disabled(! $hasMorePages)>
                Next →
            </button>
        </div>
    @endif
</div>
