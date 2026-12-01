@php
    $user = Auth::user();
    $role = $user->roles->first()?->name;

    $menu = [];

    if ($user->hasRole('admin')) {
        $menu = [
            ['label' => 'Menu utama', 'items' => [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'dashboard'],
                ['Kelas', 'admin.classrooms.index', 'admin.classrooms.*', 'kelas'],
                ['Akun', 'admin.users.index', 'admin.users.*', 'akun'],
            ]],
        ];
    } elseif ($user->hasRole('guru')) {
        $menu = [
            ['label' => 'Menu utama', 'items' => [
                ['Dashboard', 'guru.dashboard', 'guru.dashboard', 'dashboard'],
                ['Jurnal Siswa', 'guru.journals.index', 'guru.journals.*', 'jurnal'],
                ['Konsultasi', 'guru.consultations.index', 'guru.consultations.*', 'konsultasi'],
            ]],
        ];
    } elseif ($user->hasRole('siswa')) {
        $menu = [
            ['label' => 'Ruang personal', 'items' => [
                ['Dashboard', 'siswa.dashboard', 'siswa.dashboard', 'dashboard'],
                ['Jurnal', 'siswa.journals.index', 'siswa.journals.*', 'jurnal'],
                ['Ringkasan', 'siswa.progress.index', 'siswa.progress.*', 'ringkasan'],
                ['Konsultasi', 'siswa.consultations.index', 'siswa.consultations.*', 'konsultasi'],
            ]],
            ['label' => 'Kenali dirimu', 'items' => [
                ['Profil Diri', 'siswa.profile.edit', 'siswa.profile.*', 'profil'],
                ['Kekuatan & Minat', 'siswa.strengths.index', 'siswa.strengths.*', 'kekuatan'],
                ['Peta Kepribadian', 'siswa.personality.index', 'siswa.personality.*', 'peta'],
                ['Nilai Hidup', 'siswa.life_values.index', 'siswa.life_values.*', 'nilai'],
            ]],
        ];
    }
@endphp

<div class="flex h-full flex-col">
    <a href="{{ route('dashboard') }}" class="flex h-[82px] shrink-0 items-center gap-3 border-b border-white/10 px-5">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-500 text-base font-extrabold text-white shadow-lg shadow-blue-950/30">P</span>
        <span>
            <span class="block text-sm font-bold tracking-tight text-white">Pribadi ID</span>
            <span class="block text-[10px] font-medium text-slate-400">Bimbingan Konseling</span>
        </span>
    </a>

    <div class="px-5 pt-5">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Navigasi</p>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
        @foreach ($menu as $group)
            <div>
                @if ($group['label'])
                    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">{{ $group['label'] }}</p>
                @endif

                <ul class="space-y-0.5">
                    @foreach ($group['items'] as [$label, $route, $pattern, $icon])
                        @php $active = request()->routeIs($pattern); @endphp
                        <li>
                            <a href="{{ route($route) }}"
                               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-semibold transition-colors {{ $active ? 'bg-blue-600 text-white shadow-sm shadow-blue-950/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <x-icon :name="$icon" class="h-[18px] w-[18px] shrink-0 {{ $active ? 'text-white' : 'text-slate-400' }}" />
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/10 p-3">
        <a href="{{ route('profile.edit') }}" class="mb-2 flex items-center gap-3 rounded-lg px-2 py-2 transition hover:bg-white/5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-500/20 text-xs font-bold text-blue-200 ring-1 ring-blue-300/30">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}</span>
            <div class="min-w-0">
                <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                <p class="text-[11px] capitalize text-slate-400">{{ $role === 'guru' ? 'Guru BK' : $role }}</p>
                @if (\Illuminate\Support\Str::endsWith($user->email, '@dummy.test'))
                    <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-300">Akun demo</p>
                @endif
            </div>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-xs font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                <x-icon name="keluar" class="h-[18px] w-[18px] text-slate-400" />
                Keluar
            </button>
        </form>
    </div>
</div>