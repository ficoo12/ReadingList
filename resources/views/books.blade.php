<x-layout>
  <div class="container mx-auto pt-24 flex flex-col items-center gap-10">
    {{-- prop is not passed to the livewire component because render() method passes $savedBooks once to its blade view component and rerenders only that component when something changes --}}
    <livewire:saved-book-list />
    <livewire:search-book-list />
  </div>
</x-layout>
