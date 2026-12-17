<?php

namespace App\Livewire;

use App\Enums\BookStatus;
use App\Models\Book;
use Livewire\Attributes\On;
use Livewire\Component;

class SavedBookList extends Component
{

    public string $status = '';
    // this public string variable is now available in blade view component
    public string $search = '';

    //listens for the "book-saved" event dispatched by SearchBookList
    //receiving the event makes Livewire call render() again, which re-queries the saved hooks
    #[On('book-saved')]
    public function refreshList()
    {
    }
    
    public function render()
    {
        return view('livewire.saved-book-list', [
            'books' => Book::query()
            ->when($this->search, fn ($query) => $query->where('title', 'like', "%{$this->search}%"))
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->get(),
            'statuses' => BookStatus::cases(),
        ]);
    }
}
