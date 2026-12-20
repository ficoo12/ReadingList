<?php

return [

    'openlibrary' => [
        'base_url' => env('OPENLIBRARY_BASE_URL', 'https://openlibrary.org'),
        'search_cache_minutes' => (int) env('OPENLIBRARY_SEARCH_CACHE_MINUTES', 60),
    ],

];
