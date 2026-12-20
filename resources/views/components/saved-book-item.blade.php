@props(['book'])

<div x-data="{ open: false }" class="book" wire:key="{{ $book->id }}">
  <x-book-cover :url="$book->cover_url" :title="$book->title"/>
  <h3>{{ $book->title }}</h3>
  <p>{{ $book->author }}</p>
  <button x-on:click="open = true" class="details_btn">Read details</button>

  {{-- Book details modal --}}
  <x-book-details-modal :book="$book" />
</div>