<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pribadi ID — Bimbingan Konseling</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f3f6fb] font-sans text-slate-900 antialiased">
    @php($entryRoute = auth()->check() ? route('dashboard') : route('login'))

    <header class="relative z-20 border-b border-slate-200 bg-white">
        <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between gap-5 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-700 text-lg font-extrabold text-white shadow-sm">P</span>
                <span>
                    <span class="block text-sm font-extrabold tracking-tight text-slate-900">Pribadi ID</span>
                    <span class="block text-[11px] font-medium text-slate-500">Bimbingan Konseling</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 md:flex">
                <a href="{{ route('home') }}" class="text-xs font-bold text-blue-700">Beranda</a>
                <a href="#layanan" class="text-xs font-semibold text-slate-600 transition hover:text-blue-700">Layanan BK</a>
                <a href="#privasi" class="text-xs font-semibold text-slate-600 transition hover:text-blue-700">Privasi</a>
            </nav>

            <a href="{{ $entryRoute }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700 sm:px-5">
                @auth Ke dashboard @else Masuk sistem @endauth
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </header>

    <main>
        <section class="relative isolate min-h-[430px] overflow-hidden bg-[#10213b] sm:min-h-[490px]">
            <img src="{{ asset('images/school-campus.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b1d38]/95 via-[#102b55]/85 to-[#102b55]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#10213b]/40 via-transparent to-[#10213b]/10"></div>

            <div class="relative mx-auto flex min-h-[430px] max-w-7xl items-center px-4 py-16 sm:min-h-[490px] sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-[11px] font-bold uppercase tracking-[0.12em] text-blue-100 backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-sky-300"></span>
                        Ruang tumbuh dan bimbingan
                    </p>
                    <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-[58px]">
                        Selamat datang di<br>
                        <span class="text-blue-200">Pribadi ID</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm leading-6 text-blue-50/90 sm:text-base sm:leading-7">
                        Kenali dirimu, tulis refleksi, dan dapatkan pendampingan guru BK dalam satu ruang yang mendukung.
                    </p>
                    <a href="{{ $entryRoute }}" class="mt-7 inline-flex items-center gap-2 rounded-lg bg-blue-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-950/30 transition hover:bg-blue-400">
                        @auth Buka dashboard @else Masuk ke sistem @endauth
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>

        <section id="layanan" class="relative z-10 mx-auto -mt-1 max-w-7xl px-4 pb-14 pt-9 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ $entryRoute }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><x-icon name="jurnal" class="h-6 w-6" /></span>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Jurnal refleksi</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Catat cerita dan hal yang kamu pelajari.</p>
                </a>
                <a href="{{ $entryRoute }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700"><x-icon name="kekuatan" class="h-6 w-6" /></span>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Kekuatan & minat</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Temukan hal yang kamu kuasai dan sukai.</p>
                </a>
                <a href="{{ $entryRoute }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700"><x-icon name="peta" class="h-6 w-6" /></span>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Peta diri</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Kenali kepribadian dan nilai hidupmu.</p>
                </a>
                <a href="{{ $entryRoute }}" class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700"><x-icon name="konsultasi" class="h-6 w-6" /></span>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Konsultasi</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Hubungi guru BK saat butuh pendampingan.</p>
                </a>
            </div>

            <div id="privasi" class="mt-8 flex flex-col gap-5 rounded-2xl border border-blue-100 bg-blue-50 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-7">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm"><x-icon name="kunci" class="h-6 w-6" /></span>
                    <div>
                        <h2 class="font-bold text-slate-900">Ruang pribadi yang menghargai privasimu</h2>
                        <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">Kamu dapat memilih jurnal yang dibagikan kepada guru BK. Catatan pribadi tetap berada dalam kendalimu.</p>
                    </div>
                </div>
                <a href="{{ $entryRoute }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-800">
                    Masuk ke ruang BK <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-center text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <span class="font-bold text-slate-700">Pribadi ID · Bimbingan Konseling</span>
            <span>&copy; {{ date('Y') }} Pribadi ID</span>
        </div>
    </footer>
</body>
</html>
