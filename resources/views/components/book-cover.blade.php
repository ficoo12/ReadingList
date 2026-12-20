@props(['url' => null, 'title' => ''])
@if ($url)
    <div class="relative h-80" x-data="{ loaded: false, failed: false }">
        {{-- Placeholder while the cover loads --}}
        <div x-show="! loaded && ! failed"
             class="no-cover absolute inset-0 flex-col gap-2 animate-pulse">
            <x-heroicon-o-arrow-path class="size-8 animate-spin text-brand-500" aria-hidden="true" />
            <span class="text-sm text-gray-500">Cover loading…</span>
        </div>

        {{-- Shown if the cover fails to load --}}
        <div x-show="failed" x-cloak class="no-cover absolute inset-0">No cover</div>

        <img class="cover_img transition-opacity duration-300"
             :class="loaded ? 'opacity-100' : 'opacity-0'"
             src="{{ $url }}" alt="{{ $title }}" loading="lazy"
             x-init="if ($el.complete && $el.naturalWidth) loaded = true"
             x-on:load="loaded = true"
             x-on:error="failed = true">
    </div>
@else
    <div class="no-cover">No cover</div>
@endif