<div>
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-xl font-bold">My reading list</h2>
        <div>
          
        </div>
      </div>
      <div class="flex gap-2">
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
    @if(session('success'))
        <p class="alert alert-success">{{ session('success') }}</p>
    @endif
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl">
        @forelse ($books as $book)
          <x-saved-book-item :book="$book"/>
        @empty
          <p class="alert alert-empty">No saved books yet!</p>
        @endforelse
    </div>
</div>