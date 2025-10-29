<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet"/>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-white dark:bg-neutral-950">
        <div class="max-w-5xl mx-auto py-10">

            <!-- Contacts overview -->
            <x-contact.overview />

            <!-- Contacts -->
            <div class="my-10">
                <h1 class="text-2xl font-bold text-white dark:text-neutral-200">
                    Contacts
                </h1>
            </div>

            <!-- Contact list -->
            <x-contact.list />

        </div>
    </body>
</html>
