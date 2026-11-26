<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pribadi ID — Ruang untuk mengenal dirimu</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#faf9f6] text-stone-800">

    {{-- Navbar --}}
    <header class="border-b border-stone-200 bg-white">
        <div class="max-w-5xl mx-auto flex h-16 items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand-600 text-sm font-bold text-white">P</span>
                <span class="font-semibold text-stone-900">Pribadi ID</span>
            </a>

            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700 transition-colors">Ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700 transition-colors">Masuk</a>
            @endauth
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-72 h-72 opacity-70 pointer-events-none hidden sm:block">
                <x-leaf-decoration class="w-full h-full" />
            </div>

            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 py-16 sm:py-24">
                <h1 class="text-3xl sm:text-5xl font-bold text-stone-900 leading-tight max-w-xl">
                    Ruang untuk mengenal dirimu.
                </h1>
                <p class="mt-4 text-base sm:text-lg text-stone-600 max-w-lg leading-relaxed">
                    Catat kekuatan, minat, dan refleksi dirimu dari minggu ke minggu. Kamu yang memegang kendali, guru BK mendampingi.
                </p>

                <div class="mt-8">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 transition-colors shadow-sm">Ke Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 transition-colors shadow-sm">Masuk</a>
                        <p class="mt-3 text-xs text-stone-500">Belum punya akun? Hubungi admin sekolah.</p>
                    @endauth
                </div>
            </div>
        </section>

        {{-- Fitur --}}
        <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm">
                    <div class="w-11 h-11 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center">
                        <x-icon name="kekuatan" class="h-6 w-6" />
                    </div>
                    <h3 class="mt-4 font-bold text-stone-900">Kenali dirimu</h3>
                    <p class="mt-1 text-sm text-stone-600 leading-relaxed">Profil diri, kekuatan, minat, nilai hidup, dan peta kepribadian sederhana. Tanpa nilai benar atau salah.</p>
                </div>

                <div class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm">
                    <div class="w-11 h-11 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center">
                        <x-icon name="jurnal" class="h-6 w-6" />
                    </div>
                    <h3 class="mt-4 font-bold text-stone-900">Tulis refleksi</h3>
                    <p class="mt-1 text-sm text-stone-600 leading-relaxed">Jurnal mingguan dengan tiga pertanyaan singkat untuk melihat perkembanganmu.</p>
                </div>

                <div class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm">
                    <div class="w-11 h-11 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center">
                        <x-icon name="konsultasi" class="h-6 w-6" />
                    </div>
                    <h3 class="mt-4 font-bold text-stone-900">Ngobrol dengan guru BK</h3>
                    <p class="mt-1 text-sm text-stone-600 leading-relaxed">Ajukan konsultasi kapan saja. Kamu yang memilih catatan mana yang dibagikan.</p>
                </div>
            </div>

            {{-- Privasi --}}
            <div class="mt-5 bg-brand-50 border border-brand-100 rounded-2xl p-6 flex items-start gap-4">
                <div class="p-2.5 bg-white text-brand-600 rounded-xl shrink-0">
                    <x-icon name="kunci" class="h-6 w-6" />
                </div>
                <div>
                    <h3 class="font-bold text-stone-900">Catatanmu bersifat pribadi</h3>
                    <p class="mt-1 text-sm text-stone-600 leading-relaxed">Guru BK hanya bisa melihat jurnal yang kamu pilih untuk dibagikan. Kamu bisa mengubah atau menghapusnya kapan saja.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 text-center text-sm text-stone-500">
            &copy; {{ date('Y') }} Pribadi ID.
        </div>
    </footer>
</body>
</html>