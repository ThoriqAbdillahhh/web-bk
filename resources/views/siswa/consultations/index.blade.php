<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="mb-2 text-xs font-medium text-[#718a89]">Ruang personal <span class="px-1.5 text-[#b0bfba]">/</span> Konsultasi</p>
            <h2 class="font-bold text-2xl text-[#153f40] leading-tight sm:text-[28px]">
                {{ __('Kamu tidak harus sendiri.') }}
            </h2>
            <p class="mt-1 text-sm text-[#668080]">Mari kita bicarakan apa yang ada di pikiranmu.</p>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-4 space-y-6">
        
        {{-- Baris Atas: Form & Ilustrasi --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            
            {{-- Kolom Kiri: Form Pengajuan --}}
            <div class="rounded-2xl border border-[#e2e9e3] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-8">
                <h3 class="mb-5 text-lg font-bold text-[#174846]">Ajukan konsultasi</h3>
                
                <form action="#" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="topic" class="mb-2 block text-sm font-semibold text-[#315d5d]">Topik yang ingin dibicarakan</label>
                        <textarea id="topic" name="topic" rows="4" required
                            class="w-full rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm shadow-sm focus:border-[#168b82] focus:ring-[#168b82] placeholder-[#91a09e]"
                            placeholder="Apa yang ingin kamu ceritakan?"></textarea>
                        <p class="mt-2 text-xs text-[#718a89]">Permintaan ini hanya bisa dilihat oleh guru BK.</p>
                    </div>
                    
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#0f9187] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#087b74] focus:outline-none focus:ring-2 focus:ring-[#168b82] focus:ring-offset-2">
                        Ajukan Konsultasi
                    </button>
                </form>
            </div>

            {{-- Kolom Kanan: Ilustrasi & Privasi --}}
            <div class="relative flex min-h-[300px] flex-col items-center justify-center overflow-hidden rounded-2xl border border-[#e2e9e3] bg-[#f2f8f4] p-8 text-center shadow-[0_2px_10px_rgba(27,71,65,0.03)]">
                {{-- Background Ilustrasi Daun Besar (Diperbesar) --}}
                <div class="absolute inset-0 opacity-40 pointer-events-none flex items-center justify-center">
                    <x-leaf-decoration class="w-[120%] h-[120%] max-w-none" />
                </div>

                {{-- Ikon Kecil Tengah --}}
                <div class="relative z-10 bg-white p-3 rounded-full shadow-sm mb-4">
                    <svg class="w-8 h-8 text-[#168b82]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>

                <h4 class="relative z-10 text-lg font-bold text-[#174846]">Privasi kamu dijaga bersama guru BK.</h4>
                <p class="relative z-10 mt-2 text-sm text-[#5f7979]">Ceritakan dengan aman.</p>
            </div>
        </div>

        {{-- Baris Bawah: Riwayat Permintaan --}}
        <div class="bg-white border border-stone-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-stone-100 bg-stone-50/50">
                <h3 class="font-bold text-stone-800">Riwayat Permintaan</h3>
            </div>
            
            <div class="divide-y divide-stone-100">
                {{-- Item Riwayat 1 --}}
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-stone-50 transition-colors">
                    <div>
                        <p class="font-semibold text-stone-900 text-base">saya ingin membicarakan tentang perkuliahan</p>
                        <p class="text-sm text-stone-500 mt-1">22 Nov 2026</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-bold bg-[#fef9c3] text-[#a16207] border border-[#fef08a] shrink-0">
                        Menunggu
                    </span>
                </div>

                {{-- Item Riwayat 2 (Contoh Status Selesai) --}}
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-stone-50 transition-colors">
                    <div>
                        <p class="font-semibold text-stone-900 text-base">Masalah pertemanan di kelas</p>
                        <p class="text-sm text-stone-500 mt-1">10 Nov 2026</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-bold bg-[#dcfce7] text-[#166534] border border-[#bbf7d0] shrink-0">
                        Selesai
                    </span>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>