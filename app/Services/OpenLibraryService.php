<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenLibraryService
{
    public const RESULTS_PER_PAGE = 16;

    public function searchBooks(string $searchTerm, int $page = 1): ?array
    {
        $searchTerm = mb_strtolower(preg_replace('/\s+/', ' ', trim($searchTerm)));

        if ($searchTerm === '') {
            return ['books' => [], 'numFound' => 0];
        }

        $parameters = [
            'fields' => 'key,title,author_name,cover_i',
            'limit' => self::RESULTS_PER_PAGE,
            'page' => $page,
        ];

        if ($this->looksLikeIsbn($searchTerm)) {
            $parameters['isbn'] = str_replace(['-', ' '], '', $searchTerm);
        } else {
            $parameters['title'] = $searchTerm;
        }

        $cacheKey = 'openlibrary:search:'.md5(json_encode($parameters));

        $cachedResult = Cache::get($cacheKey);

        if ($cachedResult !== null) {
            return $cachedResult;
        }

        $result = $this->fetchFromApi($parameters);

        if ($result !== null) {
            Cache::put($cacheKey, $result, now()->addMinutes(config('services.openlibrary.search_cache_minutes')));
        }

        return $result;
    }

    private function fetchFromApi(array $parameters): ?array
    {
        try {
            $response = Http::baseUrl(config('services.openlibrary.base_url'))
                ->acceptJson()->timeout(5)->retry(2, 300)
                ->get('/search.json', $parameters);
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Open Library search failed', ['message' => $exception->getMessage()]);

            return null;
        }

        return [
            'books' => collect($response->json('docs', []))
                ->map(fn (array $document): array => [
                    'key' => $document['key'],
                    'title' => $document['title'] ?? 'Unknown title',
                    'authors' => implode(', ', $document['author_name'] ?? ['Unknown author']),
                    'cover_url' => isset($document['cover_i'])
                        ? "https://covers.openlibrary.org/b/id/{$document['cover_i']}-M.jpg"
                        : null,
                ])
                ->all(),
            'numFound' => (int) $response->json('numFound', 0),
        ];
    }

    private function looksLikeIsbn(string $searchTerm): bool
    {

        $digitsOnly = str_replace(['-', ' '], '', $searchTerm);

        return (bool) preg_match('/^(\d{9}[\dXx]|\d{13})$/', $digitsOnly);
    }
}
