<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
      <nav class="bg-orange-400 px-4 py-4">
        <div>
          <p class="italic text-xl"><span class="font-bold">Reading</span> List</p>
        </div>
      </nav>
      <main>
        {{ $slot }}
      </main>
      <footer class="w-full bg-orange-800 text-white py-3 mt-10">
        <p class="text-center">Reading list © {{ now()->year }}<p>
      </footer>
    </body>
</html>