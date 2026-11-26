<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="mb-2 text-xs font-medium text-[#718a89]">Ruang personal <span class="px-1.5 text-[#b0bfba]">/</span> Jurnal</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#153f40] sm:text-[28px]">{{ $journal->exists ? 'Edit jurnal' : 'Tulis jurnal' }}</h1>
            <p class="mt-1 text-sm text-[#668080]">Catat hal yang kamu pelajari tentang dirimu.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-2xl">
            <form method="POST"
                  action="{{ $journal->exists ? route('siswa.journals.update', $journal) : route('siswa.journals.store') }}"
                  class="space-y-5 rounded-2xl border border-[#e2e9e3] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-8">
                @csrf
                @if ($journal->exists) @method('PUT') @endif

                <div>
                    <x-input-label for="week_no" value="Minggu ke-" class="text-[#315d5d]" />
                    <x-text-input id="week_no" name="week_no" type="number" min="1" max="52"
                                  class="mt-1 block w-32 rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm shadow-sm focus:border-[#168b82] focus:ring-[#168b82]" :value="old('week_no', $journal->week_no)" required />
                    <x-input-error :messages="$errors->get('week_no')" class="mt-2" />
                </div>

                @foreach ([
                    'q1' => 'Apa yang aku pelajari tentang diriku minggu ini?',
                    'q2' => 'Bagaimana kepribadianku tampak di situasi nyata?',
                    'q3' => 'Apa langkahku berikutnya?',
                ] as $field => $label)
                    <div>
                        <x-input-label :for="$field" :value="$label" />
                        <textarea id="{{ $field }}" name="{{ $field }}" rows="4" required
                                  class="mt-1 block w-full rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm shadow-sm focus:border-[#168b82] focus:ring-[#168b82]">{{ old($field, $journal->$field) }}</textarea>
                        <x-input-error :messages="$errors->get($field)" class="mt-2" />
                    </div>
                @endforeach

                <label class="flex items-start gap-3 rounded-xl border border-[#dcebe3] bg-[#f2f8f4] p-4 text-sm text-[#315d5d]">
                    <input type="checkbox" name="is_shared" value="1"
                           class="mt-1 rounded border-[#b8cec1] text-[#168b82] shadow-sm focus:ring-[#168b82]"
                           @checked(old('is_shared', $journal->is_shared))>
                    <span>Bagikan jurnal ini ke guru BK. Kalau tidak dicentang, jurnal hanya bisa dilihat olehmu.</span>
                </label>

                <div class="flex flex-wrap items-center gap-3 border-t border-[#e9eeea] pt-5">
                    <x-primary-button class="rounded-lg bg-[#0f9187] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#087b74] focus:ring-[#168b82]">Simpan jurnal</x-primary-button>
                    <a href="{{ route('siswa.journals.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-[#5f7979] transition hover:bg-[#f3f7f4]">Batal</a>
                </div>
            </form>
    </div>
</x-app-layout>