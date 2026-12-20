@props(['book'])

<template x-teleport="body">
  <div x-show="open" x-cloak
       x-transition.opacity
       x-on:keydown.escape.window="open = false"
       class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

    <div x-on:click.outside="open = false"
         x-trap.noscroll="open"
         x-transition.scale.90
         role="dialog" aria-modal="true" aria-labelledby="book-title-{{ $book->id }}"
         class="w-full max-w-lg rounded-lg bg-white p-6 shadow-xl">

      <div class="flex items-start justify-between gap-4 mb-4">
        <div>
          <h2 id="book-title-{{ $book->id }}" class="text-xl font-bold">{{ $book->title }}</h2>
          <p class="italic text-brand-700">{{ $book->author }}</p>
        </div>
        <button type="button" x-on:click="open = false" aria-label="Close"
                class="p-1 rounded-md hover:bg-gray-100 cursor-pointer">
          <x-heroicon-o-x-mark class="size-6" aria-hidden="true" />
        </button>
      </div>

      <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
        <dt class="font-semibold">Status</dt>
        <dd>{{ str_replace('_', ' ', ucfirst($book->status)) }}</dd>

        <dt class="font-semibold">Rating</dt>
        <dd>{{ $book->rating ? $book->rating . ' / 5' : 'Not rated' }}</dd>

        <dt class="font-semibold">ISBN</dt>
        <dd>{{ $book->isbn ?? '—' }}</dd>
      </dl>

      <div class="mt-4">
        <h3 class="font-semibold mb-1">Notes</h3>
        <p class="text-gray-700 whitespace-pre-line">{{ $book->notes ?: 'No notes yet.' }}</p>
      </div>
    </div>
  </div>
</template>