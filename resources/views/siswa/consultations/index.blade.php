<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="mb-2 text-xs font-medium text-[#64748b]">Ruang personal <span class="px-1.5 text-[#cbd5e1]">/</span> Konsultasi</p>
            <h2 class="font-bold text-2xl text-[#1e293b] leading-tight sm:text-[28px]">
                {{ __('Kamu tidak harus sendiri.') }}
            </h2>
            <p class="mt-1 text-sm text-[#475569]">Mari kita bicarakan apa yang ada di pikiranmu.</p>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-4 space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-[#cce7dc] bg-[#e8f5ee] px-4 py-3 text-sm font-medium text-[#27685e]">{{ session('success') }}</div>
        @endif

        
        {{-- Baris Atas: Form & Ilustrasi --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            
            {{-- Kolom Kiri: Form Pengajuan --}}
            <div class="rounded-2xl border border-[#e2e8f0] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-8">
                <h3 class="mb-5 text-lg font-bold text-[#1e3a8a]">Ajukan konsultasi</h3>
                
                <form action="{{ route('siswa.consultations.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="topic" class="mb-2 block text-sm font-semibold text-[#334155]">Topik yang ingin dibicarakan</label>
                        <textarea id="topic" name="topic" rows="4" required
                            class="w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm shadow-sm focus:border-[#2563eb] focus:ring-[#2563eb] placeholder-[#94a3b8]"
                            placeholder="Apa yang ingin kamu ceritakan?">{{ old('topic') }}</textarea>
                        @error('topic') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                        <p class="mt-2 text-xs text-[#64748b]">Permintaan ini hanya bisa dilihat oleh guru BK.</p>
                    </div>
                    
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#2563eb] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-[#2563eb] focus:ring-offset-2">
                        Ajukan Konsultasi
                    </button>
                </form>
            </div>

            {{-- Kolom Kanan: Ilustrasi & Privasi --}}
            <div class="relative flex min-h-[300px] flex-col items-center justify-center overflow-hidden rounded-2xl border border-[#e2e8f0] bg-[#f8fafc] p-8 text-center shadow-[0_2px_10px_rgba(27,71,65,0.03)]">
                {{-- Background Ilustrasi Daun Besar (Diperbesar) --}}
                <div class="absolute inset-0 opacity-40 pointer-events-none flex items-center justify-center">
                    <x-leaf-decoration class="w-[120%] h-[120%] max-w-none" />
                </div>

                {{-- Ikon Kecil Tengah --}}
                <div class="relative z-10 bg-white p-3 rounded-full shadow-sm mb-4">
                    <svg class="w-8 h-8 text-[#2563eb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>

                <h4 class="relative z-10 text-lg font-bold text-[#1e3a8a]">Privasi kamu dijaga bersama guru BK.</h4>
                <p class="relative z-10 mt-2 text-sm text-[#475569]">Ceritakan dengan aman.</p>
            </div>
        </div>

        {{-- Baris Bawah: Riwayat Permintaan --}}
        <div class="bg-white border border-stone-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-stone-100 bg-stone-50/50">
                <h3 class="font-bold text-stone-800">Riwayat Permintaan</h3>
            </div>
            
            <div class="divide-y divide-stone-100">
                @forelse ($consultations as $consultation)
                    <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-stone-50 transition-colors">
                        <div>
                            <p class="font-semibold text-stone-900 text-base">{{ $consultation->topic }}</p>
                            <p class="text-sm text-stone-500 mt-1">{{ $consultation->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-bold bg-[#eff6ff] text-[#334155] border border-[#dbeafe] shrink-0">
                            Status: {{ ucfirst($consultation->status) }}
                        </span>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-sm font-semibold text-[#475569]">Belum ada permintaan konsultasi.</p>
                        <p class="mt-1 text-xs text-[#64748b]">Permintaan yang kamu ajukan akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>