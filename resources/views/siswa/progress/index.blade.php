<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-xs font-medium text-[#64748b]">Ruang personal <span class="px-1.5 text-[#cbd5e1]">/</span> Ringkasan</p>
                <h1 class="text-2xl font-bold tracking-tight text-[#1e293b] sm:text-[28px]">Ringkasan perkembangan</h1>
                <p class="mt-1 text-sm text-[#475569]">Setiap cerita membantumu mengenal diri sedikit lebih baik.</p>
            </div>
            <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#2563eb] bg-white px-4 py-2 text-sm font-semibold text-[#2563eb] transition hover:bg-[#eff6ff] focus:outline-none focus:ring-2 focus:ring-[#2563eb] print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 14h12v7H6z"/></svg>
                Cetak / Simpan PDF
            </button>
        </div>
    </x-slot>

    <div class="space-y-4 print:space-y-3">
        <section class="relative isolate overflow-hidden rounded-xl border border-[#dbeafe] bg-gradient-to-r from-[#eff6ff] to-[#eff6ff] px-5 py-5 sm:px-7">
            <div class="relative z-10 flex items-center gap-4 sm:gap-5">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#dbeafe] text-2xl font-bold text-[#1e3a8a] sm:h-[68px] sm:w-[68px]">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#1e3a8a] sm:text-xl">{{ $user->name }}</h2>
                    <span class="mt-1 inline-flex rounded-full bg-[#d5ece6] px-3 py-1 text-[11px] font-semibold text-[#475569]">{{ $user->classroom?->name ?? 'Kelas belum diatur' }}</span>
                    <p class="mt-2 text-xs text-[#587876]">Ini ceritamu, bukan penilaian tentang dirimu.</p>
                </div>
            </div>
            <div class="pointer-events-none absolute -right-8 -top-20 h-56 w-56 rounded-full border-[18px] border-white/25"></div>
            <div class="pointer-events-none absolute -right-14 -top-12 h-44 w-44 rounded-full border-[14px] border-[#cadfc9]/45"></div>
            <svg class="pointer-events-none absolute bottom-0 right-12 hidden h-32 w-32 text-[#3b82f6] sm:block" viewBox="0 0 128 128" fill="none" aria-hidden="true">
                <path d="M18 118C45 91 56 60 66 15M47 75C29 70 20 59 17 44C34 44 47 53 53 66M61 49C57 32 61 19 72 8C83 23 82 40 71 55M35 96C20 92 11 82 8 69C24 68 36 76 41 87M71 30C84 20 96 18 110 21C102 35 89 41 74 40" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M63 53 70 55M51 67l7 3M41 88l7 3" stroke="#93c5fd" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            <article class="rounded-xl border border-[#dbeafe] bg-[#eff6ff] p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#bfdbfe] text-[#1e40af]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3m15.36-6.36L5.64 18.36m12.72 0L5.64 5.64"/></svg>
                    </span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#475569]">Kekuatan</p>
                </div>
                @forelse ($kekuatan as $strength)
                    <div class="{{ $loop->first ? 'mt-3' : 'mt-3 border-t border-[#dbeafe] pt-3' }}">
                        <h3 class="text-base font-bold text-[#1e3a8a]">{{ $strength->title }}</h3>
                        @if ($strength->example)<p class="mt-1 text-xs leading-5 text-[#64748b]">{{ $strength->example }}</p>@endif
                    </div>
                @empty
                    <p class="mt-3 text-sm text-[#64748b]">Belum ada kekuatan yang dicatat.</p>
                @endforelse
            </article>

            <article class="rounded-xl border border-[#dbeafe] bg-[#eff6ff] p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#bfdbfe] text-[#2563eb]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 5.5 3 3M4 20l4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20Z"/></svg>
                    </span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#475569]">Minat</p>
                </div>
                @forelse ($minat as $interest)
                    <div class="{{ $loop->first ? 'mt-3' : 'mt-3 border-t border-[#dbeafe] pt-3' }}">
                        <h3 class="text-base font-bold text-[#1e3a8a]">{{ $interest->title }}</h3>
                        @if ($interest->example)<p class="mt-1 text-xs leading-5 text-[#64748b]">{{ $interest->example }}</p>@endif
                    </div>
                @empty
                    <p class="mt-3 text-sm text-[#64748b]">Belum ada minat yang dicatat.</p>
                @endforelse
            </article>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            <article class="flex items-center gap-4 rounded-xl border border-[#e2e8f0] bg-white p-4 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-5">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dbeafe] text-[#475569]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25c-1.4-1.1-3.1-1.75-5-1.75-1.1 0-2.1.2-3 .55v13.2c.9-.35 1.9-.55 3-.55 1.9 0 3.6.65 5 1.75m0-13.2c1.4-1.1 3.1-1.75 5-1.75 1.1 0 2.1.2 3 .55v13.2c-.9-.35-1.9-.55-3-.55-1.9 0-3.6.65-5 1.75m0-13.2v13.2"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-[#64748b]">Nilai yang kuanggap penting</p>
                    @forelse ($nilai as $value)
                        <span class="mt-1 inline-flex rounded-full bg-[#f1f5f9] px-2.5 py-1 text-sm font-bold text-[#1e3a8a]">{{ $value }}</span>
                    @empty
                        <p class="mt-1 text-sm font-semibold text-[#94a3b8]">Belum diisi</p>
                    @endforelse
                </div>
            </article>

            <article class="flex items-center justify-between gap-3 rounded-xl border border-[#e2e8f0] bg-white p-4 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-5">
                <div class="flex min-w-0 items-center gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#dbeafe] text-[#2563eb]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m14.8 9.2-2.1 4.2-4.1 1.4 2.1-4.2 4.1-1.4Z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-[#64748b]">Peta kepribadian</p>
                        <p class="mt-1 text-sm font-bold text-[#1e3a8a]">{{ $hasMap ? 'Sudah diisi' : 'Belum diisi' }}</p>
                    </div>
                </div>
                <a href="{{ route('siswa.personality.index') }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-[#2563eb] px-3 py-2 text-xs font-semibold text-[#2563eb] transition hover:bg-[#eff6ff]">
                    Buka hasil <span aria-hidden="true">→</span>
                </a>
            </article>
        </section>

        <section class="rounded-xl border border-[#e2e8f0] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#1e3a8a]">Perjalanan dari minggu ke minggu</h2>
                    <p class="mt-1 text-xs text-[#64748b]">{{ $journals->count() }} catatan tertulis. Ini catatan perkembanganmu, bukan penilaian.</p>
                </div>
                <a href="{{ route('siswa.journals.index') }}" class="text-xs font-semibold text-[#2563eb] hover:text-[#1e3a8a] print:hidden">Lihat jurnal <span aria-hidden="true">→</span></a>
            </div>

            @forelse ($journals as $journal)
                <article class="mt-5 border-t border-[#e2e8f0] pt-4 first:border-0 first:pt-0">
                    <div class="grid gap-4 sm:grid-cols-[120px_1fr_1fr] sm:divide-x sm:divide-[#e2e8f0]">
                        <div class="flex items-start gap-3">
                            <span class="mt-1 flex h-3 w-3 shrink-0 rounded-full bg-[#1d4ed8] ring-4 ring-[#dbeafe]"></span>
                            <div>
                                <h3 class="text-xs font-bold text-[#1e3a8a]">Minggu ke-{{ $journal->week_no }}</h3>
                                <p class="mt-1 text-[11px] text-[#94a3b8]">{{ $journal->created_at->translatedFormat('F Y') }}</p>
                            </div>
                        </div>
                        <div class="sm:px-5">
                            <h4 class="text-[11px] font-bold text-[#334155]">Yang kupelajari</h4>
                            <p class="mt-1 text-xs leading-5 text-[#475569]">{{ $journal->q1 }}</p>
                        </div>
                        <div class="sm:px-5">
                            <h4 class="text-[11px] font-bold text-[#334155]">Langkah berikutnya</h4>
                            <p class="mt-1 text-xs leading-5 text-[#475569]">{{ $journal->q3 }}</p>
                            @if ($journal->feedback)
                                <div class="mt-3 rounded-lg bg-[#eff6ff] p-3">
                                    <h4 class="text-[11px] font-bold text-[#334155]">Umpan balik guru BK</h4>
                                    <p class="mt-1 text-xs leading-5 text-[#475569]">{{ $journal->feedback->content }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="mt-4 rounded-lg bg-[#f8fafc] px-4 py-5 text-center">
                    <p class="text-sm font-semibold text-[#475569]">Perjalananmu dimulai dari cerita pertama.</p>
                    <a href="{{ route('siswa.journals.create') }}" class="mt-2 inline-flex text-xs font-semibold text-[#2563eb] hover:text-[#1e3a8a]">Tulis jurnal <span class="ml-1" aria-hidden="true">→</span></a>
                </div>
            @endforelse
        </section>

        <p class="border-t border-[#e2e8f0] pt-4 text-center text-[11px] text-[#94a3b8] print:hidden">Tumbuh tidak harus terburu-buru.</p>
    </div>
</x-app-layout>
