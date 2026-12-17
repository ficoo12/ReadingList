<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\OpenLibraryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    // Display a listing of the resource
    public function index(Request $request, OpenLibraryService $openLibrary): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $searchTerm = $validated['search'] ?? '';
        $hasSearched = $searchTerm !== '';
        // laravel turns each key from the array into variable that is why I can acess $savedBooks "immediately" on the frontend
        return view('books', [
            'searchTerm' => $searchTerm,
            'hasSearched' => $hasSearched,
            'searchResults' => $hasSearched ? $openLibrary->searchBooks($searchTerm) : [],
            'savedBooks' => Book::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        //validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'cover_url' => 'nullable|url|max:255',
        ]);

        //create a book
        Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'cover_url' => $validated['cover_url'],
        ]);
        
        return redirect()->back()->with('success', 'Book saved to the list!');
    }
}
