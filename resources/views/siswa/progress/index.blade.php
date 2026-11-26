<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-xs font-medium text-[#718a89]">Ruang personal <span class="px-1.5 text-[#b0bfba]">/</span> Ringkasan</p>
                <h1 class="text-2xl font-bold tracking-tight text-[#153f40] sm:text-[28px]">Ringkasan perkembangan</h1>
                <p class="mt-1 text-sm text-[#668080]">Setiap cerita membantumu mengenal diri sedikit lebih baik.</p>
            </div>
            <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#168b82] bg-white px-4 py-2 text-sm font-semibold text-[#168b82] transition hover:bg-[#eff8f4] focus:outline-none focus:ring-2 focus:ring-[#168b82] print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 14h12v7H6z"/></svg>
                Cetak / Simpan PDF
            </button>
        </div>
    </x-slot>

    <div class="space-y-4 print:space-y-3">
        <section class="relative isolate overflow-hidden rounded-xl border border-[#dcebe3] bg-gradient-to-r from-[#e7f2eb] to-[#e9f3ee] px-5 py-5 sm:px-7">
            <div class="relative z-10 flex items-center gap-4 sm:gap-5">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#c9ddc9] text-2xl font-bold text-[#174846] sm:h-[68px] sm:w-[68px]">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#174846] sm:text-xl">{{ $user->name }}</h2>
                    <span class="mt-1 inline-flex rounded-full bg-[#d5ece6] px-3 py-1 text-[11px] font-semibold text-[#34766e]">{{ $user->classroom?->name ?? 'Kelas belum diatur' }}</span>
                    <p class="mt-2 text-xs text-[#587876]">Ini ceritamu, bukan penilaian tentang dirimu.</p>
                </div>
            </div>
            <div class="pointer-events-none absolute -right-8 -top-20 h-56 w-56 rounded-full border-[18px] border-white/25"></div>
            <div class="pointer-events-none absolute -right-14 -top-12 h-44 w-44 rounded-full border-[14px] border-[#cadfc9]/45"></div>
            <svg class="pointer-events-none absolute bottom-0 right-12 hidden h-32 w-32 text-[#609371] sm:block" viewBox="0 0 128 128" fill="none" aria-hidden="true">
                <path d="M18 118C45 91 56 60 66 15M47 75C29 70 20 59 17 44C34 44 47 53 53 66M61 49C57 32 61 19 72 8C83 23 82 40 71 55M35 96C20 92 11 82 8 69C24 68 36 76 41 87M71 30C84 20 96 18 110 21C102 35 89 41 74 40" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M63 53 70 55M51 67l7 3M41 88l7 3" stroke="#9CBF9D" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            <article class="rounded-xl border border-[#eee5cb] bg-[#fff7e5] p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#f9e7b5] text-[#52796e]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3m15.36-6.36L5.64 18.36m12.72 0L5.64 5.64"/></svg>
                    </span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#668080]">Kekuatan</p>
                </div>
                @forelse ($kekuatan as $strength)
                    <div class="{{ $loop->first ? 'mt-3' : 'mt-3 border-t border-[#eee5cb] pt-3' }}">
                        <h3 class="text-base font-bold text-[#234d4b]">{{ $strength->title }}</h3>
                        @if ($strength->example)<p class="mt-1 text-xs leading-5 text-[#617b78]">{{ $strength->example }}</p>@endif
                    </div>
                @empty
                    <p class="mt-3 text-sm text-[#748a85]">Belum ada kekuatan yang dicatat.</p>
                @endforelse
            </article>

            <article class="rounded-xl border border-[#e7e1f1] bg-[#f4f0fa] p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#e6def7] text-[#7468b5]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 5.5 3 3M4 20l4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20Z"/></svg>
                    </span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#668080]">Minat</p>
                </div>
                @forelse ($minat as $interest)
                    <div class="{{ $loop->first ? 'mt-3' : 'mt-3 border-t border-[#e7e1f1] pt-3' }}">
                        <h3 class="text-base font-bold text-[#234d4b]">{{ $interest->title }}</h3>
                        @if ($interest->example)<p class="mt-1 text-xs leading-5 text-[#617b78]">{{ $interest->example }}</p>@endif
                    </div>
                @empty
                    <p class="mt-3 text-sm text-[#748a85]">Belum ada minat yang dicatat.</p>
                @endforelse
            </article>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            <article class="flex items-center gap-4 rounded-xl border border-[#e2e8e4] bg-white p-4 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-5">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#e6f1eb] text-[#3d756c]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25c-1.4-1.1-3.1-1.75-5-1.75-1.1 0-2.1.2-3 .55v13.2c.9-.35 1.9-.55 3-.55 1.9 0 3.6.65 5 1.75m0-13.2c1.4-1.1 3.1-1.75 5-1.75 1.1 0 2.1.2 3 .55v13.2c-.9-.35-1.9-.55-3-.55-1.9 0-3.6.65-5 1.75m0-13.2v13.2"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-[#718888]">Nilai yang kuanggap penting</p>
                    @forelse ($nilai as $value)
                        <span class="mt-1 inline-flex rounded-full bg-[#eff5f1] px-2.5 py-1 text-sm font-bold text-[#234d4b]">{{ $value }}</span>
                    @empty
                        <p class="mt-1 text-sm font-semibold text-[#829493]">Belum diisi</p>
                    @endforelse
                </div>
            </article>

            <article class="flex items-center justify-between gap-3 rounded-xl border border-[#e2e8e4] bg-white p-4 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-5">
                <div class="flex min-w-0 items-center gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#eeeafb] text-[#766cc0]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m14.8 9.2-2.1 4.2-4.1 1.4 2.1-4.2 4.1-1.4Z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-[#718888]">Peta kepribadian</p>
                        <p class="mt-1 text-sm font-bold text-[#234d4b]">{{ $hasMap ? 'Sudah diisi' : 'Belum diisi' }}</p>
                    </div>
                </div>
                <a href="{{ route('siswa.personality.index') }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-[#168b82] px-3 py-2 text-xs font-semibold text-[#168b82] transition hover:bg-[#eff8f4]">
                    Buka hasil <span aria-hidden="true">→</span>
                </a>
            </article>
        </section>

        <section class="rounded-xl border border-[#e2e8e4] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#174846]">Perjalanan dari minggu ke minggu</h2>
                    <p class="mt-1 text-xs text-[#718888]">{{ $journals->count() }} catatan tertulis. Ini catatan perkembanganmu, bukan penilaian.</p>
                </div>
                <a href="{{ route('siswa.journals.index') }}" class="text-xs font-semibold text-[#168b82] hover:text-[#075e59] print:hidden">Lihat jurnal <span aria-hidden="true">→</span></a>
            </div>

            @forelse ($journals as $journal)
                <article class="mt-5 border-t border-[#edf0ec] pt-4 first:border-0 first:pt-0">
                    <div class="grid gap-4 sm:grid-cols-[120px_1fr_1fr] sm:divide-x sm:divide-[#e5ebe7]">
                        <div class="flex items-start gap-3">
                            <span class="mt-1 flex h-3 w-3 shrink-0 rounded-full bg-[#15978b] ring-4 ring-[#e3f2ed]"></span>
                            <div>
                                <h3 class="text-xs font-bold text-[#214b4b]">Minggu ke-{{ $journal->week_no }}</h3>
                                <p class="mt-1 text-[11px] text-[#829493]">{{ $journal->created_at->translatedFormat('F Y') }}</p>
                            </div>
                        </div>
                        <div class="sm:px-5">
                            <h4 class="text-[11px] font-bold text-[#345b57]">Yang kupelajari</h4>
                            <p class="mt-1 text-xs leading-5 text-[#668080]">{{ $journal->q1 }}</p>
                        </div>
                        <div class="sm:px-5">
                            <h4 class="text-[11px] font-bold text-[#345b57]">Langkah berikutnya</h4>
                            <p class="mt-1 text-xs leading-5 text-[#668080]">{{ $journal->q3 }}</p>
                            @if ($journal->feedback)
                                <div class="mt-3 rounded-lg bg-[#edf7f3] p-3">
                                    <h4 class="text-[11px] font-bold text-[#345b57]">Umpan balik guru BK</h4>
                                    <p class="mt-1 text-xs leading-5 text-[#668080]">{{ $journal->feedback->content }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="mt-4 rounded-lg bg-[#f5f8f5] px-4 py-5 text-center">
                    <p class="text-sm font-semibold text-[#476866]">Perjalananmu dimulai dari cerita pertama.</p>
                    <a href="{{ route('siswa.journals.create') }}" class="mt-2 inline-flex text-xs font-semibold text-[#168b82] hover:text-[#075e59]">Tulis jurnal <span class="ml-1" aria-hidden="true">→</span></a>
                </div>
            @endforelse
        </section>

        <p class="border-t border-[#e4e9e5] pt-4 text-center text-[11px] text-[#8a9b98] print:hidden">Tumbuh tidak harus terburu-buru.</p>
    </div>
</x-app-layout>
