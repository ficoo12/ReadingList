<section id="my-list" class="bg-amber-200" x-data="{layout: $persist('grid')}">
  <div class="container mx-auto py-10 px-2">
    <div class="flex mb-6 flex-col gap-2 xl:flex-row xl:justify-between">
      <div class="flex items-center flex-col gap-2 md:flex-row justify-between">
        <h2 class="text-xl font-bold">My reading list</h2>
        <div class="flex">
          <button type="button"  x-on:click="if (layout !== 'grid') { layout = 'grid'; $wire.updateListing() }"
          :class="layout === 'grid' ? 'bg-brand-500' : 'bg-white'"
          class="flex gap-2 items-center px-3 rounded-md border-2 border-r-0 border-gray-900 cursor-pointer rounded-tr-none rounded-br-none w-30 py-2">
            <x-heroicon-o-squares-2x2 class="size-6 bg-brand-100 p-1 rounded-md" />
            Grid
          </button>
          <button type="button" x-on:click="if (layout !== 'carousel') { layout = 'carousel'; $wire.updateListing() }"
                  :class="layout === 'carousel' ? 'bg-brand-500' : 'bg-white'"
                  class="flex gap-2 items-center px-3 rounded-md border-2 border-gray-900 cursor-pointer border-l-0 rounded-tl-none rounded-bl-none w-30 py-2">
            <x-heroicon-o-view-columns class="size-6 bg-brand-100 p-1 rounded-md"  />
            Carousel
          </button>
        </div>
      </div>
      <div class="flex flex-col gap-2 lg:flex-row justify-end">
        <div class="search">
          <input class="search-field" type="text" wire:model.live.debounce.300ms="search" placeholder="Find book from the list..."/>
          <x-heroicon-o-magnifying-glass
          class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-5 text-gray-500"
          aria-hidden="true" />
        </div>
        <select class="select-field" wire:model.live="status">
          <option value="">All books</option>
          @foreach($statuses as $status)
            <option value={{ $status->value }}>
              {{ str_replace('_', ' ', ucfirst($status->value)) }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    <x-flash-message type="success" />
    <div class="relative w-full">
      <div x-ref="track"
           :class="layout === 'grid'
              ? 'grid grid-cols-2 md:grid-cols-4 gap-3'
              : 'carousel flex gap-3 overflow-x-auto snap-x snap-mandatory pb-4 *:shrink-0 *:w-56 *:snap-start'">
          @forelse ($books as $book)
            <x-saved-book-item :book="$book"/>
          @empty
            <p class="alert alert-empty">No saved books yet!</p>
          @endforelse
          @if ($books->hasMorePages())
            <div  x-show="layout === 'carousel'" x-cloak class="load-more-books">
              <button type="button" wire:click="loadMore">Load more books</button>
            </div>
          @endif
      </div>
      <div x-show="layout === 'grid'" x-cloak class="w-full mt-6">
        {{ $books->links() }} 
      </div>
      <div x-show="layout === 'carousel'" x-cloak class="flex justify-end gap-2 mt-2">
        <button type="button" x-on:click="$refs.track.scrollBy({ left: -300, behavior: 'smooth' })"
                class="px-3 py-1 rounded-md bg-white border-2 border-gray-900 cursor-pointer">←</button>
        <button type="button" x-on:click="$refs.track.scrollBy({ left: 300, behavior: 'smooth' })"
                class="px-3 py-1 rounded-md bg-white border-2 border-gray-900 cursor-pointer">→</button>
      </div>
    </div>
  </div>
</section>