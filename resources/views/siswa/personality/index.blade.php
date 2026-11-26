<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="mb-2 text-xs font-medium text-[#718a89]">Kenali dirimu <span class="px-1.5 text-[#b0bfba]">/</span> Peta kepribadian</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#153f40] sm:text-[28px]">Peta kepribadian</h1>
            <p class="mt-1 text-sm text-[#668080]">Gambaran dirimu saat ini, bukan label permanen.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-5">
            @if (session('status'))
                <div class="rounded bg-green-100 text-green-800 px-4 py-2">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded bg-red-100 text-red-800 px-4 py-2">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <p class="rounded-xl border border-[#dcebe3] bg-[#e8f2ed] px-4 py-3 text-sm leading-6 text-[#315e5a]">
                Tidak ada jawaban benar atau salah, dan tidak ada nilai. Ini gambaran dirimu saat ini,
                bukan label permanen. Kamu bisa mengubahnya kapan saja. Catatan ini hanya bisa kamu lihat sendiri.
            </p>

            <form method="POST" action="{{ route('siswa.personality.update') }}" class="space-y-6">
                @csrf @method('PUT')

                @foreach ($dimensions as $dimKey => $dim)
                    <div class="rounded-2xl border border-[#e2e9e3] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-6">
                        <h3 class="mb-4 text-base font-bold text-[#174846]">{{ $dim['label'] }}</h3>

                        @foreach ($dim['statements'] as $id => $text)
                            <div class="mb-4">
                                <p class="text-sm leading-6 text-[#315d5d]">{{ $text }}</p>
                                <div class="mt-2 flex flex-wrap gap-x-5 gap-y-2 text-sm text-[#5f7979]">
                                    @foreach ($options as $opt)
                                        <label class="inline-flex items-center gap-2">
                                            <input type="radio" name="answers[{{ $id }}]" value="{{ $opt }}" class="border-[#b8cec1] text-[#168b82] focus:ring-[#168b82]"
                                                   @checked(old("answers.$id", $answers[$id] ?? null) === $opt)>
                                            {{ ucfirst($opt) }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <label class="block text-sm font-semibold text-[#315d5d]">Penjelasan dengan kata-katamu sendiri (boleh kosong)</label>
                        <textarea name="notes[{{ $dimKey }}]" rows="2" maxlength="500"
                                  class="mt-2 w-full rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm shadow-sm focus:border-[#168b82] focus:ring-[#168b82]">{{ old("notes.$dimKey", $notes[$dimKey] ?? '') }}</textarea>
                    </div>
                @endforeach

                <button class="inline-flex items-center rounded-lg bg-[#0f9187] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#087b74] focus:outline-none focus:ring-2 focus:ring-[#168b82] focus:ring-offset-2">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>