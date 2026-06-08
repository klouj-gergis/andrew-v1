<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <title>{{ config('app.name', 'Laravel') }}</title>

    </head>
    <body class="bg-gray-900 text-white p-6 max-w-xl mx-auto h-fit">
        <a href="/">home</a>
        <a href="/about">about</a>
        <a href="/contact">contact</a>  
      {{ $slot }}
    </body>
</html>
