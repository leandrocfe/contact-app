<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>

        @livewireStyles
        @vite(['resources/css/app.css'])
    </head>
    <body class="antialiased bg-white dark:bg-neutral-950">

        {{ $slot }}
        @livewireScriptConfig

        @vite(['resources/js/app.js'])
    </body>
</html>
