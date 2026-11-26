<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-xs font-medium text-[#718a89]">Ruang personal <span class="px-1.5 text-[#b0bfba]">/</span> Dashboard</p>
                <h1 class="text-2xl font-bold tracking-tight text-[#153f40] sm:text-[28px]">Halo, {{ Auth::user()->name }}</h1>
                <p class="mt-1 text-sm text-[#668080]">Senang kamu kembali. Ada cerita apa hari ini?</p>
            </div>
            <p class="text-xs font-medium text-[#5f7979]">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <section class="relative isolate overflow-hidden rounded-2xl border border-[#dcebe3] bg-gradient-to-br from-[#e7f2eb] via-[#e8f3ee] to-[#dcece5]">
            <div class="relative z-10 max-w-xl px-6 py-7 sm:px-8 sm:py-9 md:max-w-[55%]">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#3d958b]">Waktu untuk dirimu</p>
                <h2 class="mt-2 max-w-md text-2xl font-bold leading-tight tracking-tight text-[#174846] sm:text-[27px]">Langkah kecil untuk<br class="hidden sm:block"> lebih mengenal diri.</h2>
                <p class="mt-2 max-w-md text-sm leading-6 text-[#547474]">Luangkan waktu sejenak. Tulis apa yang kamu rasakan, pikirkan, atau pelajari hari ini.</p>
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <a href="{{ route('siswa.journals.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0f9187] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#087b74] focus:outline-none focus:ring-2 focus:ring-[#0f9187] focus:ring-offset-2 focus:ring-offset-[#e7f2eb]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
                        Tulis jurnal
                    </a>
                    <a href="{{ route('siswa.journals.index') }}" class="text-sm font-semibold text-[#16887f] transition hover:text-[#075e59]">Lihat jurnal saya</a>
                </div>
            </div>
            <div class="pointer-events-none absolute -bottom-5 right-0 top-0 hidden w-[45%] items-end justify-center md:flex">
                <svg viewBox="0 0 360 230" class="h-full w-full max-w-[390px]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="264" cy="69" r="37" fill="#F9DC82"/>
                    <path d="M33 176C77 134 104 104 134 49M91 125C63 118 49 103 43 84C70 82 92 96 103 110M118 91C111 67 117 47 132 31C148 53 148 76 132 98M64 150C42 143 28 130 22 111C46 109 66 121 77 136" stroke="#247A68" stroke-width="5" stroke-linecap="round"/>
                    <path d="M134 147C164 127 203 123 241 138L294 157C302 160 306 168 303 176L292 204C289 211 281 214 273 211L226 194C194 182 166 184 140 198L134 147Z" fill="#FFFDF5" stroke="#286B60" stroke-width="5" stroke-linejoin="round"/>
                    <path d="M134 147C114 139 93 141 75 153L86 189C104 183 122 187 140 198L134 147Z" fill="#F7F1DC" stroke="#286B60" stroke-width="5" stroke-linejoin="round"/>
                    <path d="M141 157C158 149 179 148 197 153M145 169C162 162 178 161 196 165M224 151L270 165M221 164L263 177" stroke="#D8DDC9" stroke-width="3" stroke-linecap="round"/>
                    <path d="M212 186L270 122C275 117 283 118 287 123C291 127 290 134 286 139L230 201L212 186Z" fill="#138E80" stroke="#16534F" stroke-width="4" stroke-linejoin="round"/>
                    <path d="M212 186L207 208L230 201L212 186Z" fill="#E8C77A" stroke="#16534F" stroke-width="4" stroke-linejoin="round"/>
                    <path d="M284 124L291 116C295 112 301 113 304 116C307 120 307 125 303 129L296 136" fill="#F6E9BC" stroke="#16534F" stroke-width="4" stroke-linejoin="round"/>
                    <path d="M321 164C337 152 344 139 346 122M337 146C324 144 316 136 313 125C326 124 337 131 342 140" stroke="#6D9E78" stroke-width="4" stroke-linecap="round"/>
                    <ellipse cx="198" cy="209" rx="119" ry="10" fill="#BCD7C8" fill-opacity=".4"/>
                </svg>
            </div>
            <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full border-[18px] border-white/20 sm:hidden"></div>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            <div class="flex items-center gap-4 rounded-xl border border-[#e4e9e5] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)]">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#e4f2ee] text-[#24776e]">
                    <x-icon name="jurnal" class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-xs font-semibold text-[#688181]">Jurnal minggu ini</p>
                    <p class="mt-0.5 text-2xl font-bold text-[#174846]">{{ $journalCount }} <span class="text-sm font-medium text-[#668080]">entri minggu ini</span></p>
                    <p class="mt-0.5 text-xs text-[#829493]">Ruang untuk setiap ceritamu</p>
                </div>
            </div>
            <div class="flex items-center justify-between gap-4 rounded-xl border border-[#e4e9e5] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)]">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#e4f2ee] text-[#24776e]">
                        <x-icon name="konsultasi" class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-[#688181]">Status konsultasi</p>
                        <p class="mt-0.5 text-base font-bold text-[#174846]">{{ $latestConsultation ? ucfirst($latestConsultation->status) : 'Belum ada permintaan' }}</p>
                        <p class="mt-1 text-xs text-[#829493]">{{ $latestConsultation ? 'Status permintaan konsultasi terakhirmu.' : 'Kamu bisa menghubungi guru BK saat siap.' }}</p>
                    </div>
                </div>
                <a href="{{ route('siswa.consultations.index') }}" class="shrink-0 text-xs font-semibold text-[#11877e] hover:text-[#075e59]">Lihat <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section class="grid gap-4 lg:grid-cols-[1.8fr_1fr]">
            <div class="overflow-hidden rounded-xl border border-[#e4e9e5] bg-white shadow-[0_2px_10px_rgba(27,71,65,0.03)]">
                <div class="flex items-center justify-between border-b border-[#edf0ec] px-5 py-4">
                    <h2 class="text-base font-bold text-[#174846]">Jurnal terakhirmu</h2>
                    <a href="{{ route('siswa.journals.index') }}" class="text-xs font-semibold text-[#11877e] hover:text-[#075e59]">Lihat semua <span aria-hidden="true">→</span></a>
                </div>
                <div class="divide-y divide-[#edf0ec]">
                    @forelse ($latestJournals as $journal)
                        <article class="flex gap-4 p-4 sm:px-5">
                            <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-lg bg-[#eaf4f0] text-[#275856]">
                                <span class="text-sm font-bold">{{ $journal->created_at->format('d') }}</span>
                                <span class="text-[10px]">{{ $journal->created_at->translatedFormat('M') }}</span>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-[#214b4b]">Jurnal minggu ke-{{ $journal->week_no }}</h3>
                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-[#718888]">{{ $journal->q1 }}</p>
                                <p class="mt-1 text-[11px] text-[#91a09e]">{{ $journal->created_at->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        </article>
                    @empty
                        <div class="px-5 py-8 text-center">
                            <p class="text-sm font-semibold text-[#476866]">Belum ada jurnal.</p>
                            <a href="{{ route('siswa.journals.create') }}" class="mt-2 inline-flex text-xs font-semibold text-[#168b82] hover:text-[#075e59]">Tulis jurnal pertamamu</a>
                        </div>
                    @endforelse
                </div>
            </div>
            <aside class="relative flex min-h-48 flex-col justify-center overflow-hidden rounded-xl border border-[#f0e7c9] bg-[#fff7df] p-6">
                <svg class="mb-4 h-10 w-10 text-[#558575]" viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M7 36C20 29 28 19 39 7M22 24C15 23 10 19 8 13C15 13 21 17 24 22M30 16C28 10 30 6 34 3C38 8 38 13 34 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <h2 class="text-lg font-bold text-[#174846]">Tidak harus sempurna.</h2>
                <p class="mt-2 max-w-xs text-sm leading-6 text-[#647c77]">Refleksi bukan tentang jawaban yang benar. Mulailah dari satu hal kecil yang kamu rasakan hari ini.</p>
                <div class="pointer-events-none absolute -bottom-16 -right-8 h-36 w-36 rounded-full bg-[#e5edcf]/70"></div>
            </aside>
        </section>

        <p class="border-t border-[#e4e9e5] pt-4 text-center text-[11px] text-[#8a9b98]">Kenali dirimu, dengan caramu sendiri.</p>
    </div>
</x-app-layout>
