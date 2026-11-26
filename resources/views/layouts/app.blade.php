<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Pribadi ID') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f7f8f4] text-[#173f40]">
        <div x-data="{ open: false }" class="min-h-screen lg:pl-56 print:pl-0">
            @include('layouts.navigation')

            <!-- Top bar (ponsel) -->
            <div class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-[#e4e9e5] bg-white/95 px-4 backdrop-blur lg:hidden print:hidden">
                <button type="button" @click="open = true"
                        class="-ml-1 rounded-lg p-2 text-[#315d5d] hover:bg-[#eff5f1]" aria-label="Buka menu">
                    <x-icon name="menu" class="h-6 w-6" />
                </button>
                <span class="font-semibold text-[#163f40]">Pribadi ID</span>
            </div>

            @isset($header)
                <header>
                    <div class="mx-auto max-w-[1180px] px-4 pt-6 sm:px-6 lg:px-8">{{ $header }}</div>
                </header>
            @endisset

            <main class="mx-auto max-w-[1180px] px-4 pb-10 pt-5 sm:px-6 lg:px-8 print:px-0">{{ $slot }}</main>
        </div>
    </body>
</html>