<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Attributes\On;
use Livewire\Component;

class SavedBookList extends Component
{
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
        if($this->search) {
            return view('livewire.saved-book-list', [
                'books' => Book::where('title', 'LIKE', "%{$this->search}%")->get(),
            ]);
        }

        return view('livewire.saved-book-list', [
            'books' => Book::all()
        ]);
    }
}
