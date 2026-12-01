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
    <body class="font-sans text-slate-900 antialiased">
        <main class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
            <img src="{{ asset('images/school-campus.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-br from-[#0b1d38]/85 via-[#102b55]/75 to-[#1d4ed8]/65"></div>
            <div class="absolute inset-0 bg-slate-950/10 backdrop-blur-[2px]"></div>

            <section class="relative z-10 w-full max-w-[420px] rounded-2xl border border-white/70 bg-white px-6 py-6 shadow-[0_30px_90px_rgba(4,20,45,0.35)] sm:px-8 sm:py-7">
                <div class="mb-4 text-center">
                    <a href="{{ route('home') }}" class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white shadow-lg shadow-blue-900/20">P</a>
                    <h1 class="mt-2 text-lg font-extrabold tracking-tight text-slate-900">Pribadi ID</h1>
                    <p class="mt-1 text-xs font-medium text-slate-500">Portal Bimbingan Konseling</p>
                </div>
                {{ $slot }}
            </section>
        </main>
    </body>
</html>