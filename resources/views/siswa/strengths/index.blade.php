<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-stone-900 leading-tight">
                {{ __('Kekuatan & Minat') }}
            </h2>
            <p class="text-sm text-stone-500 mt-1">Catatan di halaman ini hanya bisa kamu lihat sendiri. Tidak ada nilai benar atau salah.</p>
        </div>
    </x-slot>

    <div class="mx-auto mt-2 max-w-6xl space-y-5">
        @if (session('status'))
            <div class="rounded-xl border border-[#cce7dc] bg-[#e8f5ee] px-4 py-3 text-sm font-medium text-[#27685e]">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">Periksa kembali isian yang belum valid.</div>
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            @foreach ([
                ['kind' => 'kekuatan', 'label' => 'Kekuatan', 'items' => $kekuatan, 'placeholder' => 'Misal: Aku pandai menjelaskan sesuatu ke teman'],
                ['kind' => 'minat', 'label' => 'Minat', 'items' => $minat, 'placeholder' => 'Misal: Aku suka menggambar'],
            ] as $section)
                <section class="space-y-4">
                    <div class="rounded-2xl border border-[#e2e8f0] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-6">
                        <h3 class="text-lg font-bold text-[#1e3a8a]">{{ $section['label'] }}ku</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($section['items'] as $item)
                                <article class="rounded-xl border border-[#dbeafe] bg-[#f8fafc] p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h4 class="text-sm font-bold text-[#1e3a8a]">{{ $item->title }}</h4>
                                            @if ($item->example)
                                                <p class="mt-1 whitespace-pre-line text-sm leading-5 text-[#475569]">{{ $item->example }}</p>
                                            @endif
                                        </div>
                                        <form method="POST" action="{{ route('siswa.strengths.destroy', $item) }}" onsubmit="return confirm('Hapus catatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-[#bd584b] hover:bg-red-50">Hapus</button>
                                        </form>
                                    </div>
                                </article>
                            @empty
                                <p class="rounded-xl border border-dashed border-[#cbd5e1] px-4 py-6 text-center text-sm text-[#64748b]">
                                    Belum ada {{ strtolower($section['label']) }} yang dicatat.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    <form method="POST" action="{{ route('siswa.strengths.store') }}" class="space-y-4 rounded-2xl border border-[#e2e8f0] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-6">
                        @csrf
                        <input type="hidden" name="kind" value="{{ $section['kind'] }}">
                        <h4 class="font-bold text-[#1e3a8a]">Tambah {{ strtolower($section['label']) }}</h4>
                        <div>
                            <label for="title-{{ $section['kind'] }}" class="mb-1 block text-sm font-semibold text-[#334155]">{{ $section['label'] }}</label>
                            <input id="title-{{ $section['kind'] }}" name="title" type="text" value="{{ old('title') }}" maxlength="100" required
                                   class="w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm shadow-sm focus:border-[#2563eb] focus:ring-[#2563eb]"
                                   placeholder="{{ $section['placeholder'] }}">
                            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="example-{{ $section['kind'] }}" class="mb-1 block text-sm font-semibold text-[#334155]">Contoh pengalaman nyata <span class="font-normal text-[#64748b]">(boleh kosong)</span></label>
                            <textarea id="example-{{ $section['kind'] }}" name="example" rows="3" maxlength="1000"
                                      class="w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm shadow-sm focus:border-[#2563eb] focus:ring-[#2563eb]"
                                      placeholder="Ceritakan pengalaman yang menunjukkan hal tersebut.">{{ old('example') }}</textarea>
                            @error('example') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-[#2563eb] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-[#2563eb] focus:ring-offset-2">
                            Simpan {{ strtolower($section['label']) }}
                        </button>
                    </form>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>