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
    <body class="bg-[#f3f6fb] font-sans text-slate-900 antialiased">
        <div x-data="{ open: false }" class="min-h-screen lg:pl-[260px] print:pl-0">
            @include('layouts.navigation')

            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm lg:hidden print:hidden">
                <div class="flex items-center gap-3">
                <button type="button" @click="open = true"
                        class="rounded-lg p-2 text-slate-600 hover:bg-slate-100" aria-label="Buka menu">
                    <x-icon name="menu" class="h-6 w-6" />
                </button>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-sm font-extrabold text-white">P</span>
                        <span>
                            <span class="block text-sm font-bold leading-tight text-slate-900">Pribadi ID</span>
                            <span class="block text-[10px] font-medium text-slate-500">Bimbingan Konseling</span>
                        </span>
                    </a>
                </div>
                <a href="{{ route('profile.edit') }}" class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-800" aria-label="Pengaturan akun">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2)) }}
                </a>
            </header>

            <div class="sticky top-0 z-20 hidden h-[72px] items-center justify-between border-b border-slate-200 bg-white/95 px-6 backdrop-blur lg:flex print:hidden">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-600">Portal sekolah</p>
                    <p class="mt-0.5 text-sm font-semibold text-slate-700">Bimbingan Konseling</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-2 py-1.5 transition hover:bg-slate-50">
                    <span class="text-right">
                        <span class="block text-sm font-bold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="block text-[11px] text-slate-500">{{ auth()->user()->roles->first()?->name === 'guru' ? 'Guru BK' : ucfirst(auth()->user()->roles->first()?->name ?? '') }}</span>
                    </span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-xs font-extrabold text-blue-800 ring-2 ring-white">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2)) }}
                    </span>
                </a>
            </div>

            <main class="mx-auto max-w-[1600px] px-4 pb-10 pt-6 sm:px-6 lg:px-8 lg:pt-8 print:px-0">
                @isset($header)
                    <header class="mb-6">{{ $header }}</header>
                @endisset
                {{ $slot }}
            </main>
        </div>
    </body>
</html>