@props(['type'])
@if (session($type))
  <p wire:key="flash-{{ $type }}-{{ uniqid() }}"
      x-data="{ show: true }"
      x-init="setTimeout(() => show = false, 3000)"
      x-show="show"
      x-transition.opacity.duration.300ms
      role="status"
      class="alert alert-{{ $type }} fixed top-4 left-1/2 -translate-x-1/2 z-50 shadow-lg">
      {{ session($type) }}
  </p>
@endif