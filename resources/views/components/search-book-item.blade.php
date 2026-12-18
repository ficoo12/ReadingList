@props(['book'])

<div class="book" wire:key="{{ $book['key'] }}" class="relative">
  @if ($book['cover_url'])
  <img class="cover_img" src="{{ $book['cover_url'] }}" alt="{{ $book['title'] }}" loading="lazy">
  @else
      <div class="no-cover">No cover</div>
  @endif
  <h3 class="font-bold">{{ $book['title'] }}</h3>
  <p class="text-sm text-gray-600">{{ $book['authors'] }}</p>
  <button class="save_btn" wire:loading.attr="disabled" wire:target="save" wire:click="save('{{ $book['key'] }}')">+ Add to list 📚</button>
</div>