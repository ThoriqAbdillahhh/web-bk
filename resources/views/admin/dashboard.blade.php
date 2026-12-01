<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-700">Administrator</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola akun, kelas, dan akses portal sekolah.</p>
            </div>
            <p class="text-xs font-medium text-slate-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-r from-[#10213b] via-[#173b69] to-[#2563eb] px-6 py-7 text-white shadow-sm sm:px-8 sm:py-8">
            <img src="{{ asset('images/school-campus.jpg') }}" alt="" class="absolute inset-y-0 right-0 hidden h-full w-[58%] object-cover object-center opacity-20 mix-blend-screen lg:block">
            <div class="absolute inset-0 bg-gradient-to-r from-[#10213b] via-[#173b69]/95 to-transparent"></div>
            <div class="relative flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div class="max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-blue-200">Panel pengelolaan</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ Auth::user()->name }}</h2>
                    <p class="mt-2 text-sm leading-6 text-blue-100/85">Atur pengguna dan kelas sekolah dari satu tempat.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-xs font-bold text-blue-900 transition hover:bg-blue-50">
                        <x-icon name="akun" class="h-4 w-4" /> Tambah akun
                    </a>
                    <a href="{{ route('admin.classrooms.create') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-white/20">
                        <x-icon name="kelas" class="h-4 w-4" /> Tambah kelas
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-3">
            <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><x-icon name="akun" class="h-6 w-6" /></span>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total siswa</p>
                    <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">{{ $totalSiswa }}</p>
                </div>
            </article>
            <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><x-icon name="profil" class="h-6 w-6" /></span>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total guru BK</p>
                    <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">{{ $totalGuru }}</p>
                </div>
            </article>
            <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-700"><x-icon name="kelas" class="h-6 w-6" /></span>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total kelas</p>
                    <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">{{ $totalKelas }}</p>
                </div>
            </article>
        </section>

        <section class="grid gap-5 lg:grid-cols-[1.35fr_0.85fr]">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-bold text-slate-900">Akses cepat</h2>
                        <p class="mt-1 text-xs text-slate-500">Kelola data utama portal.</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-700"><x-icon name="dashboard" class="h-5 w-5" /></span>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('admin.users.index') }}" class="group flex items-center gap-3 rounded-lg border border-slate-200 p-4 transition hover:border-blue-200 hover:bg-blue-50/60">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700"><x-icon name="akun" class="h-5 w-5" /></span>
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-slate-800">Data pengguna</span>
                            <span class="mt-0.5 block text-xs text-slate-500">Lihat dan kelola akun</span>
                        </span>
                        <span class="ml-auto text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('admin.classrooms.index') }}" class="group flex items-center gap-3 rounded-lg border border-slate-200 p-4 transition hover:border-blue-200 hover:bg-blue-50/60">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700"><x-icon name="kelas" class="h-5 w-5" /></span>
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-slate-800">Data kelas</span>
                            <span class="mt-0.5 block text-xs text-slate-500">Atur kelas dan guru BK</span>
                        </span>
                        <span class="ml-auto text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600" aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <aside class="rounded-xl border border-blue-100 bg-blue-50 p-5 sm:p-6">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-blue-700">Langkah pengaturan</p>
                <h2 class="mt-2 text-lg font-bold text-slate-900">Siapkan ruang sekolah</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Buat akun guru BK, tambahkan kelas, lalu tetapkan guru pendamping melalui pengaturan kelas.</p>
            </aside>
        </section>
    </div>
</x-app-layout>
