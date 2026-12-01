<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-700">Guru BK</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau jurnal dan permintaan konsultasi siswa.</p>
            </div>
            <p class="text-xs font-medium text-slate-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-r from-[#10213b] via-[#173b69] to-[#2563eb] px-6 py-7 text-white shadow-sm sm:px-8 sm:py-8">
            <img src="{{ asset('images/school-campus.jpg') }}" alt="" class="absolute inset-y-0 right-0 hidden h-full w-[58%] object-cover object-center opacity-20 mix-blend-screen lg:block">
            <div class="absolute inset-0 bg-gradient-to-r from-[#10213b] via-[#173b69]/95 to-transparent"></div>
            <div class="relative flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-blue-200">Ruang pendampingan</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Selamat datang, {{ Auth::user()->nickname ?: Auth::user()->name }}</h2>
                    <p class="mt-2 text-sm text-blue-100/85">
                        {{ $classroom ? 'Kelas pendampingan: ' . $classroom->name : 'Kelas pendampingan belum ditetapkan. Hubungi admin untuk mengaturnya.' }}
                    </p>
                </div>
                @if ($classroom)
                    <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white">
                        <x-icon name="kelas" class="h-4 w-4" /> {{ $classroom->name }}
                    </span>
                @endif
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2">
            <a href="{{ route('guru.journals.index') }}" class="group flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-200 hover:shadow-md sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><x-icon name="jurnal" class="h-6 w-6" /></span>
                    <span>
                        <span class="block text-xs font-semibold text-slate-500">Jurnal belum direspons</span>
                        <span class="mt-1 block text-2xl font-extrabold text-slate-900">{{ $unreadJournalCount }}</span>
                    </span>
                </div>
                <span class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600" aria-hidden="true">→</span>
            </a>
            <a href="{{ route('guru.consultations.index') }}" class="group flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-amber-200 hover:shadow-md sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><x-icon name="konsultasi" class="h-6 w-6" /></span>
                    <span>
                        <span class="block text-xs font-semibold text-slate-500">Konsultasi menunggu</span>
                        <span class="mt-1 block text-2xl font-extrabold text-slate-900">{{ $pendingConsultationCount }}</span>
                    </span>
                </div>
                <span class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600" aria-hidden="true">→</span>
            </a>
        </section>

        <section class="grid gap-5 lg:grid-cols-2">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><x-icon name="jurnal" class="h-5 w-5" /></span>
                    <div class="min-w-0">
                        <h2 class="font-bold text-slate-900">Jurnal siswa</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">Tinjau jurnal yang dibagikan siswa dan berikan umpan balik.</p>
                        <a href="{{ route('guru.journals.index') }}" class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-blue-700 hover:text-blue-900">Buka jurnal <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700"><x-icon name="konsultasi" class="h-5 w-5" /></span>
                    <div class="min-w-0">
                        <h2 class="font-bold text-slate-900">Permintaan konsultasi</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">Tinjau permintaan dan perbarui status pendampingan.</p>
                        <a href="{{ route('guru.consultations.index') }}" class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-blue-700 hover:text-blue-900">Buka konsultasi <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </article>
        </section>
    </div>
</x-app-layout>
