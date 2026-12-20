<?php

namespace App\Livewire;

use App\Enums\BookStatus;
use App\Models\Book;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class SavedBookList extends Component
{
    use WithPagination;

    public string $status = '';

    // this public string variable is now available in blade view component
    public string $search = '';

    // locked is added to prevent client manipulations with per page paramater
    #[Locked]
    public int $perPage = 12;

    public function loadMore(): void
    {
        $this->resetPage();
        $this->perPage += 12;
    }

    // needed for paginating to work properly when user switches from grid layout to carouel layout and vice versa
    public function updateListing(): void
    {
        $this->resetPage();
        $this->perPage = 12;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    // listens for the "book-saved" event dispatched by SearchBookList
    // receiving the event makes Livewire call render() again, which re-queries the saved hooks
    #[On('book-saved')]
    public function refreshList(): void {}

    public function render(): View
    {
        return view('livewire.saved-book-list', [
            'books' => Book::query()
                ->when($this->search, fn ($query) => $query->where('title', 'like', "%{$this->search}%"))
                ->when($this->status, fn ($query) => $query->where('status', $this->status))
                ->latest('id')
                ->paginate($this->perPage),
            'statuses' => BookStatus::cases(),
        ]);
    }
}
