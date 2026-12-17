<?php

namespace App\Livewire;

use App\Models\Book;
use App\Services\OpenLibraryService;
use Livewire\Component;

class SearchBookList extends Component
{
    public string $search = '';
    public ?array $searchResults = [];
    public function render()
    {
        return view('livewire.search-book-list', [
            // every action on the client causes rerendering(saving action included), this version which is comented out, cals api again after saving the book which is unecessary because search input did not change 
            // 'hasSearched' => $hasSearched,
            // 'searchResults' => $hasSearched ? $openLibraryService->searchBooks($this->search) : [],
            //that is why on render we only return current search parameter
            'hasSearched' => mb_strlen(trim($this->search)) >= 3
        ]);
    }

    public function save(string $key){
        $result = collect($this->searchResults ?? [])->firstWhere('key', $key);

        if($result === null){
            return;
        }

        //firstOrCreate ensures that no book is saved twice.
        $book = Book::firstOrCreate([
            'title' => $result['title'],
            'author' => $result['authors'],
        ],[
            'cover_url' => $result['cover_url'],
        ]);

        if (!$book->wasRecentlyCreated) {
            session()->flash('info', 'This book is already on your list.');
            return;
        }

        session()->flash('success', 'Book saved to your list!');
        $this->dispatch('book-saved');
    }

    //this method is called automatically whenever $search paramater changes
    public function updatedSearch(OpenLibraryService $openLibraryService){
        if(mb_strlen(trim($this->search)) < 3){
            $this->searchResults = [];
            return;
        }

        $this->searchResults = $openLibraryService->searchBooks(($this->search));
    }


}
