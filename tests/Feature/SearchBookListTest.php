<?php

use App\Livewire\SearchBookList;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
it('does not call the api when the search is shorter than 3 characters', function () {
    Http::fake();

    Livewire::test(SearchBookList::class)
        ->set('search', 'ab')
        ->assertSet('searchResults', [])
        ->assertSet('numFound', 0);

    Http::assertNothingSent();
});

it('calls the api once the search has 3 or more characters', function () {
    Http::fake(['*' => Http::response(['docs' => [], 'numFound' => 0])]);

    Livewire::test(SearchBookList::class)
        ->set('search', 'abc');

    Http::assertSentCount(1);
});
