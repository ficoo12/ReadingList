<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Component;

class SavedBookList extends Component
{
    // this public string variable is now available in blade view component
    public string $search = '';
    // public $count = 0;

    // public function increment()
    // {
    //     $this->count += 1;
    // }
    // public function decrement()
    // {
    //     $this->count -= 1;
    // }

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
