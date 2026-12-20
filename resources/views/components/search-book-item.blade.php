@props(['book'])

<div class="book" wire:key="{{ $book['key'] }}" >
  <x-book-cover :url="$book['cover_url']" :title="$book['title']" />
  <h3 class="font-bold">{{ $book['title'] }}</h3>
  <p class="text-sm text-gray-600">{{ $book['authors'] }}</p>
  <button class="save_btn" wire:loading.attr="disabled" wire:target="save" wire:click="save('{{ $book['key'] }}')">+ Add to list 📚</button>
</div>