<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="mb-2 text-xs font-medium text-[#64748b]">Kenali dirimu <span class="px-1.5 text-[#cbd5e1]">/</span> Profil diri</p>
                <h2 class="font-bold text-2xl text-stone-900 leading-tight">
                    {{ __('Profil Diri') }}
                </h2>
                <p class="text-sm text-[#475569] mt-1">Kenali dirimu, mulai dari ceritamu.</p>
            </div>
            <div class="text-sm font-medium text-stone-600 bg-white px-4 py-2 rounded-lg border border-stone-200 shadow-sm">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-2">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            {{-- Kolom Kiri: Form --}}
            <div class="lg:col-span-2 rounded-2xl border border-[#e2e8f0] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-[#cce7dc] bg-[#e8f5ee] px-4 py-3 text-sm font-medium text-[#27685e]">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        Profil belum dapat disimpan. Periksa kembali isianmu.
                    </div>
                @endif

                <form action="{{ route('siswa.profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Kelas (Readonly) --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#64748b] mb-1">Kelas</label>
                        <p class="text-base font-semibold text-[#0f172a]">{{ $user->classroom?->name ?? '-' }}</p>
                    </div>

                    {{-- Nama Panggilan --}}
                    <div>
                        <label for="nickname" class="mb-2 block text-sm font-semibold text-[#334155]">Nama Panggilan</label>
                        <x-text-input id="nickname" name="nickname" type="text" class="w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" value="{{ old('nickname', $user->nickname ?? '') }}" required />
                    </div>

                    {{-- Tentang Diriku --}}
                    <div>
                        <label for="bio" class="mb-2 block text-sm font-semibold text-[#334155]">Tentang Diriku (singkat)</label>
                        <textarea id="bio" name="bio" rows="5" class="w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm shadow-sm placeholder-[#94a3b8] focus:border-[#2563eb] focus:ring-[#2563eb]" placeholder="Ceritakan hal-hal sederhana tentang dirimu...">{{ old('bio', $user->bio ?? '') }}</textarea>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div>
                        <button type="submit" class="inline-flex justify-center items-center rounded-lg bg-[#2563eb] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-[#2563eb] focus:ring-offset-2">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kolom Kanan: Ilustrasi & Quote --}}
            <div class="space-y-4">
                {{-- Kotak Ilustrasi Daun --}}
                <div class="relative h-48 overflow-hidden rounded-2xl border border-[#e2e8f0] bg-[#f8fafc] shadow-[0_2px_10px_rgba(27,71,65,0.03)]">
                    <div class="absolute inset-0 opacity-80 pointer-events-none flex items-center justify-center">
                        <x-leaf-decoration class="w-[150%] h-[150%] max-w-none" />
                    </div>
                </div>

                {{-- Kotak Quote --}}
                <div class="rounded-2xl border border-[#e2e8f0] bg-white p-6 text-center shadow-[0_2px_10px_rgba(27,71,65,0.03)]">
                    <p class="text-base font-medium leading-relaxed text-[#334155]">
                        Ceritakan kisahmu dengan kata-katamu sendiri, kami siap mendengarkan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>