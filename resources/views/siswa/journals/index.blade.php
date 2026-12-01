<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-xs font-medium text-[#64748b]">Ruang personal <span class="px-1.5 text-[#cbd5e1]">/</span> Jurnal</p>
                <h1 class="text-2xl font-bold tracking-tight text-[#1e293b] sm:text-[28px]">Jurnal refleksi</h1>
                <p class="mt-1 text-sm text-[#475569]">Ruang untuk berhenti sejenak, bercerita, dan mengenal diri.</p>
            </div>
            <a href="{{ route('siswa.journals.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#2563eb] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-[#2563eb] focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
                Tulis jurnal
            </a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if (session('success'))
            <div class="rounded-xl border border-[#cce7dc] bg-[#e8f5ee] px-4 py-3 text-sm font-medium text-[#27685e]">{{ session('success') }}</div>
        @endif

        <div class="flex items-start gap-3 rounded-xl border border-[#dbeafe] bg-[#eff6ff] px-4 py-3 text-sm text-[#334155]">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#2563eb]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.3c0 4.3 3.2 7.8 7.5 9.7 4.3-1.9 7.5-5.4 7.5-9.7V6L12 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
            <p>Kamu yang memilih cerita mana yang dibagikan kepada guru BK.</p>
        </div>

        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1.8fr)_minmax(230px,1fr)]">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold text-[#334155]">Catatan mingguanmu</h2>
                    <span class="shrink-0 rounded-full bg-[#eff6ff] px-3 py-1 text-xs font-medium text-[#64748b]">{{ $journals->count() }} catatan</span>
                </div>

                @forelse ($journals as $journal)
                    <article class="rounded-xl border border-[#e2e8f0] bg-white p-4 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#e2e8f0] pb-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#64748b]">Catatan mingguan</p>
                                <h2 class="mt-1 text-base font-bold text-[#1e3a8a]">Minggu ke-{{ $journal->week_no }}</h2>
                                <p class="mt-1 text-xs text-[#94a3b8]">{{ $journal->created_at->translatedFormat('d F Y') }}</p>
                            </div>
                            @if ($journal->is_shared)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#eff6ff] px-3 py-1.5 text-[10px] font-semibold text-[#1d4ed8]">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.9M14 3.1a4 4 0 0 1 0 7.8M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
                                    Dibagikan ke guru BK
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#f1f5f9] px-3 py-1.5 text-[10px] font-semibold text-[#475569]">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                                    Pribadi
                                </span>
                            @endif
                        </div>

                        <div class="mt-3 space-y-3">
                            @foreach ([
                                'Apa yang aku pelajari tentang diriku?' => $journal->q1,
                                'Bagaimana kepribadianku tampak di situasi nyata?' => $journal->q2,
                                'Apa langkahku berikutnya?' => $journal->q3,
                            ] as $question => $answer)
                                <div class="flex gap-3">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#dbeafe] text-xs font-bold text-[#245653]">{{ $loop->iteration }}</span>
                                    <div><h3 class="text-xs font-bold text-[#1e3a8a]">{{ $question }}</h3><p class="mt-1 whitespace-pre-line text-xs leading-5 text-[#475569]">{{ $answer }}</p></div>
                                </div>
                            @endforeach
                        </div>

                        @if ($journal->feedback)
                            <div class="mt-4 rounded-lg border-l-4 border-[#2563eb] bg-[#eef7f2] px-4 py-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-[#3b82f6]">Umpan balik guru BK</p>
                                <p class="mt-1 whitespace-pre-line text-xs text-[#334155]">{{ $journal->feedback->content }}</p>
                            </div>
                        @endif

                        <div class="mt-3 flex items-center justify-between border-t border-[#e2e8f0] pt-3">
                            <a href="{{ route('siswa.journals.edit', $journal) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e2e8f0] px-3 py-1.5 text-xs font-semibold text-[#475569] hover:bg-[#f8fafc]">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.9 4.1 3 3L8 19l-4 1 1-4L16.9 4.1Z"/></svg>
                                Edit jurnal
                            </a>
                            <form method="POST" action="{{ route('siswa.journals.destroy', $journal) }}" onsubmit="return confirm('Hapus jurnal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-[#bd584b] hover:text-[#963c32]">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-[#cbd5e1] bg-white px-6 py-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#eff6ff] text-[#2563eb]">
                            <x-icon name="jurnal" class="h-6 w-6" />
                        </div>
                        <h3 class="mt-3 text-sm font-bold text-[#1e3a8a]">Belum ada catatan</h3>
                        <p class="mt-1 text-xs text-[#64748b]">Mulai dari satu hal kecil yang ingin kamu ingat.</p>
                        <a href="{{ route('siswa.journals.create') }}" class="mt-4 inline-flex rounded-lg bg-[#2563eb] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1d4ed8]">Tulis jurnal pertama</a>
                    </div>
                @endforelse
            </div>

            <aside class="space-y-4">
                <div class="rounded-xl border border-[#dbeafe] bg-[#eff6ff] p-6 text-center">
                    <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-[#bfdbfe] text-[#1e40af]">
                        <svg class="h-12 w-12 -rotate-12" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m28 8 7 6-20 23-8 3 2-8L28 8Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m25 11 7 6M8 17l-3-2m4 8-4 1m34-4 3-2"/></svg>
                    </div>
                    <h2 class="text-xl font-bold leading-snug text-[#1e3a8a]">Mulai dari hal sederhana.</h2>
                    <p class="mt-3 text-sm font-semibold leading-6 text-[#334155]">Apa satu hal kecil yang ingin kamu ingat dari hari ini?</p>
                    <div class="mt-4 border-t border-[#cbd5e1] pt-4 text-xs leading-5 text-[#64748b]">Tidak perlu tulisan yang sempurna.<br>Cukup jujur pada dirimu.</div>
                </div>
                <div class="flex gap-3 rounded-xl border border-[#e2e8f0] bg-white p-4">
                    <svg class="h-5 w-5 shrink-0 text-[#475569]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    <div><h3 class="text-xs font-bold text-[#1e3a8a]">Tentang privasi</h3><p class="mt-1 text-xs leading-5 text-[#64748b]">Catatan berlabel Pribadi tidak dibagikan kepada guru BK.</p></div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
