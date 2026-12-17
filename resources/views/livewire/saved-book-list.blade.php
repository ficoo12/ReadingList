<div>
    <h2 class="text-xl font-bold mb-4">My reading list</h2>
    <input class="rounded-full border-2 border-gray-900 bg-gray-100 w-full p-2" type="text" wire:model.live.debounce.300ms="search" placeholder="Find book from the list..."/>

    <select wire:model.live="status">
      <option value="">All books</option>
      @foreach($statuses as $status)
        <option value={{ $status->value }}>
          {{ str_replace('_', ' ', ucfirst($status->value)) }}
        </option>
      @endforeach
    </select>

    @if(session('success'))
        <p class="text-green-700 mb-4">{{ session('success') }}</p>
    @endif
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl">
        @forelse ($books as $book)
            <div wire:key="{{ $book->id }}">
              @if ($book->cover_url)
                  <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" loading="lazy">
              @else
                  <div class="bg-gray-200 aspect-2/3 flex items-center justify-center">No cover</div>
              @endif
              <h3 class="font-bold">{{ $book->title }}</h3>
              <p class="text-sm text-gray-600">{{ $book->author }}</p>
            </div>
        @empty
          <p class="text-gray-500">No saved books yet!</p>
        @endforelse
      </div>
</div>