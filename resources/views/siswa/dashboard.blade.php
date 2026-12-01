<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-700">Ruang personal</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-r from-[#10213b] via-[#173b69] to-[#2563eb] px-6 py-7 text-white shadow-sm sm:px-8 sm:py-8">
            <img src="{{ asset('images/school-campus.jpg') }}" alt="" class="absolute inset-y-0 right-0 hidden h-full w-[58%] object-cover object-center opacity-20 mix-blend-screen lg:block">
            <div class="absolute inset-0 bg-gradient-to-r from-[#10213b] via-[#173b69]/95 to-transparent"></div>
            <div class="relative max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-blue-200">Ruang tumbuhmu</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ Auth::user()->name }}</h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-blue-100/85">Luangkan waktu untuk mengenali dirimu. Tulis refleksi atau hubungi guru BK saat kamu membutuhkan pendampingan.</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('siswa.journals.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-xs font-bold text-blue-900 transition hover:bg-blue-50">
                        <x-icon name="jurnal" class="h-4 w-4" /> Tulis jurnal
                    </a>
                    <a href="{{ route('siswa.consultations.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-white/20">
                        <x-icon name="konsultasi" class="h-4 w-4" /> Konsultasi
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2">
            <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><x-icon name="jurnal" class="h-6 w-6" /></span>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Jurnal minggu ini</p>
                    <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">{{ $journalCount }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">Entri yang kamu tulis minggu ini</p>
                </div>
            </article>
            <article class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700"><x-icon name="konsultasi" class="h-6 w-6" /></span>
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Status konsultasi</p>
                        <p class="mt-1 text-base font-bold text-slate-900">{{ $latestConsultation ? ucfirst($latestConsultation->status) : 'Belum ada permintaan' }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $latestConsultation ? 'Permintaan konsultasi terakhirmu' : 'Guru BK siap mendampingi saat kamu perlu' }}</p>
                    </div>
                </div>
                <a href="{{ route('siswa.consultations.index') }}" class="shrink-0 text-xs font-bold text-blue-700 hover:text-blue-900">Lihat <span aria-hidden="true">→</span></a>
            </article>
        </section>

        <section class="grid gap-5 lg:grid-cols-[1.4fr_0.8fr]">
            <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Jurnal terakhirmu</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Refleksi yang sudah kamu tulis</p>
                    </div>
                    <a href="{{ route('siswa.journals.index') }}" class="text-xs font-bold text-blue-700 hover:text-blue-900">Lihat semua <span aria-hidden="true">→</span></a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($latestJournals as $journal)
                        <article class="flex gap-4 px-5 py-4">
                            <span class="flex h-11 w-11 shrink-0 flex-col items-center justify-center rounded-lg bg-blue-50 text-blue-800">
                                <span class="text-sm font-extrabold leading-none">{{ $journal->created_at->format('d') }}</span>
                                <span class="mt-1 text-[9px] uppercase">{{ $journal->created_at->translatedFormat('M') }}</span>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-slate-800">Jurnal minggu ke-{{ $journal->week_no }}</h3>
                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500">{{ $journal->q1 }}</p>
                                <p class="mt-1 text-[10px] text-slate-400">{{ $journal->created_at->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        </article>
                    @empty
                        <div class="px-5 py-8 text-center">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-500"><x-icon name="jurnal" class="h-5 w-5" /></span>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada jurnal.</p>
                            <a href="{{ route('siswa.journals.create') }}" class="mt-2 inline-flex text-xs font-bold text-blue-700 hover:text-blue-900">Tulis jurnal pertamamu</a>
                        </div>
                    @endforelse
                </div>
            </article>

            <aside class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-blue-700">Jelajahi ruangmu</p>
                <h2 class="mt-2 text-lg font-bold text-slate-900">Kenali dirimu lebih dekat</h2>
                <p class="mt-1 text-sm leading-6 text-slate-500">Catat hal yang kamu sukai dan temukan nilai yang penting buatmu.</p>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('siswa.strengths.index') }}" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-blue-50 hover:text-blue-800">
                        Kekuatan & minat <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('siswa.personality.index') }}" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-blue-50 hover:text-blue-800">
                        Peta kepribadian <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('siswa.life_values.index') }}" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-blue-50 hover:text-blue-800">
                        Nilai hidup <span aria-hidden="true">→</span>
                    </a>
                </div>
            </aside>
        </section>
    </div>
</x-app-layout>
