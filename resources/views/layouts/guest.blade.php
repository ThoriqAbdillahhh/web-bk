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
    <body class="font-sans text-[#173f40] antialiased bg-[#f7f8f4]">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
            <div class="pointer-events-none absolute -left-20 -top-20 h-64 w-64 rounded-full border-[24px] border-[#e4f0e8]"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-16 h-72 w-72 rounded-full border-[26px] border-[#e8f1e8]"></div>
            
            {{-- Logo --}}
            <div class="relative z-10">
                <a href="/">
                    <div class="mb-6 flex items-center gap-2.5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#17a496] to-[#087d76] text-lg font-bold text-white shadow-sm shadow-teal-900/15">P</span>
                        <span class="text-xl font-bold tracking-tight text-[#173f40]">Pribadi ID</span>
                    </div>
                </a>
            </div>

            {{-- Kartu Form --}}
            <div class="relative z-10 mt-2 w-full max-w-md rounded-2xl border border-[#e2e9e3] bg-white px-6 py-8 shadow-[0_12px_36px_rgba(27,71,65,0.07)] sm:px-8">
                {{ $slot }}
            </div>
            
            <p class="relative z-10 mt-7 text-sm text-[#718a89]">&copy; {{ date('Y') }} Pribadi ID.</p>
        </div>
    </body>
</html>