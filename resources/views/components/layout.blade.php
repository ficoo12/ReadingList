<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-dvh flex flex-col">
      <nav class="bg-white px-4 py-4 border-b-2 border-gray-300 flex items-center justify-between">
        <div>
          <p class="text-xl flex items-center"><span class="text-3xl lg:text-6xl mr-2">📚</span><span class="font-bold text-brand-500 italic pr-0.5">Reading</span>List</p>
        </div>
        <div class="flex gap-2" x-data>
          <button x-on:click="document.getElementById('my-list').scrollIntoView({behavior: 'smooth'})" class="secBtn" type="button">My list</button>
          <button x-on:click="document.getElementById('find-book').scrollIntoView({behavior: 'smooth'})" class="mainBtn" type="button">Find book</button>
        </div>
      </nav>
      <main class="flex-1">
        {{ $slot }}
      </main>
      <footer class="w-full bg-white text-gray-900 py-3 border-t-2 border-gray-300">
        <p class="text-center">Reading list © {{ now()->year }}<p>
      </footer>
    </body>
</html>