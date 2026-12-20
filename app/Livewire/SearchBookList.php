<?php

namespace App\Livewire;

use App\Models\Book;
use App\Services\OpenLibraryService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SearchBookList extends Component
{
    #[Locked]
    public int $page = 1;

    #[Locked]
    public int $numFound = 0;

    public string $search = '';

    #[Locked]
    public ?array $searchResults = [];

    public function render(): View
    {
        return view('livewire.search-book-list', [
            // every action on the client causes rerendering(saving action included), this version which is comented out, cals api again after saving the book which is unecessary because search input did not change
            // 'hasSearched' => $hasSearched,
            // 'searchResults' => $hasSearched ? $openLibraryService->searchBooks($this->search) : [],
            // that is why on render we only return current search parameter
            'hasSearched' => mb_strlen(trim($this->search)) >= 3,
            'hasMorePages' => $this->page * OpenLibraryService::RESULTS_PER_PAGE < $this->numFound,
        ]);
    }

    public function save(string $key): void
    {
        $result = collect($this->searchResults ?? [])->firstWhere('key', $key);

        if ($result === null) {
            return;
        }

        // firstOrCreate ensures that no book is saved twice.
        $book = Book::firstOrCreate([
            'title' => $result['title'],
            'author' => $result['authors'],
        ], [
            'cover_url' => $result['cover_url'],
        ]);

        if (! $book->wasRecentlyCreated) {
            session()->flash('info', 'This book is already on your list.');

            return;
        }

        session()->flash('success', 'Book saved to your list!');
        $this->dispatch('book-saved');
    }

    public function updatedSearch(OpenLibraryService $openLibraryService): void
    {
        $this->page = 1; // a new search always starts on page 1
        $this->loadResults($openLibraryService);
    }

    public function goToNextPage(OpenLibraryService $openLibraryService): void
    {
        if ($this->page * OpenLibraryService::RESULTS_PER_PAGE >= $this->numFound) {
            return;
        }
        $this->page++;
        $this->loadResults($openLibraryService);
    }

    public function goToPreviousPage(OpenLibraryService $openLibraryService): void
    {
        if ($this->page > 1) {
            $this->page--;
            $this->loadResults($openLibraryService);
        }
    }

    private function loadResults(OpenLibraryService $openLibraryService): void
    {
        if (mb_strlen(trim($this->search)) < 3) {
            $this->searchResults = [];
            $this->numFound = 0;

            return;
        }

        $result = $openLibraryService->searchBooks($this->search, $this->page);

        $this->searchResults = $result['books'] ?? null;
        $this->numFound = $result['numFound'] ?? 0;
    }
}
