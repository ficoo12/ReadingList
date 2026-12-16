<?php

namespace App\Http\Controllers;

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

        return view('books', [
            'searchTerm' => $searchTerm,
            'hasSearched' => $hasSearched,
            'searchResults' => $hasSearched ? $openLibrary->searchBooks($searchTerm) : [],
        ]);
    }
}
