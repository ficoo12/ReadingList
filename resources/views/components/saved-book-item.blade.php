@props(['book'])

<div class="book" wire:key="{{ $book->id }}"">
  @if ($book->cover_url)
      <img class="cover_img" src="{{ $book->cover_url }}" alt="{{ $book->title }}" loading="lazy">
  @else
      <div class="no-cover">No cover</div>
  @endif
  <h3>{{ $book->title }}</h3>
  <p>{{ $book->author }}</p>
</div>