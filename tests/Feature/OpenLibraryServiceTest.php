<?php

use App\Services\OpenLibraryService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('caches results so the api is only called once', function () {
    Http::fake(['*' => Http::response(['docs' => [], 'numFound' => 0])]);

    app(OpenLibraryService::class)->searchBooks('Harry');
    app(OpenLibraryService::class)->searchBooks('  HARRY  ');

    Http::assertSentCount(1);
});

it('searches by isbn when the term looks like an isbn', function () {
    Http::fake(['*' => Http::response(['docs' => [], 'numFound' => 0])]);

    app(OpenLibraryService::class)->searchBooks('978-0-441-17271-9');

    Http::assertSent(fn (Request $request) => $request['isbn'] === '9780441172719');
});

it('returns empty results without calling the api for a blank search', function () {
    Http::fake();

    $result = app(OpenLibraryService::class)->searchBooks('   ');

    expect($result)->toBe(['books' => [], 'numFound' => 0]);
    Http::assertNothingSent();
});