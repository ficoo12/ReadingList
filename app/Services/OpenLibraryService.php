<?php

  namespace App\Services;

  use Illuminate\Http\Client\ConnectionException;
  use Illuminate\Http\Client\RequestException;
  use Illuminate\Support\Facades\Http;
  use Illuminate\Support\Facades\Log;
  
  class OpenLibraryService {

    public function searchBooks(string $searchTerm): ?array
    {
      $searchTerm = trim($searchTerm);

      if($searchTerm === '') {
        return [];
      }

      $parameters = [
        'fields' => 'key,title,author_name,cover_i',
        'limit' => 20,
      ];

      if($this->looksLikeIsbn($searchTerm)) {
        $parameters['isbn'] = str_replace(['-', ' '], '', $searchTerm);
      } else{
        $parameters['title'] = $searchTerm;
      }

      try{
        $response = Http::baseUrl(config('services.openlibrary.base_url'))->acceptJson()->timeout(10)->retry(2, 300)->get('/search.json', $parameters);
      }
      catch (ConnectionException|RequestException $exception) {
        Log::warning('Open Library search failed', ['message' => $exception->getMessage()]);

        return null;
    }

    return collect($response->json('docs', []))
    ->map(fn (array $document): array => [
        'key' => $document['key'],
        'title' => $document['title'] ?? 'Unknown title',
        'authors' => implode(', ', $document['author_name'] ?? ['Unknown author']),
        'cover_url' => isset($document['cover_i'])
            ? "https://covers.openlibrary.org/b/id/{$document['cover_i']}-M.jpg"
            : null
    ])
    ->all();
    }

    private function looksLikeIsbn(string $searchTerm): bool {

      $digitsOnly = str_replace(['-', ' '], '', $searchTerm);

      return (bool) preg_match('/^(\d{9}[\dXx]|\d{13})$/', $digitsOnly);
    }
  }

?>