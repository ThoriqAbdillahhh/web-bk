@php
    $user = Auth::user();
    $role = $user->roles->first()?->name;

    $menu = [];

    if ($user->hasRole('admin')) {
        $menu = [
            ['label' => null, 'items' => [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'dashboard'],
                ['Kelas', 'admin.classrooms.index', 'admin.classrooms.*', 'kelas'],
                ['Akun', 'admin.users.index', 'admin.users.*', 'akun'],
            ]],
        ];
    } elseif ($user->hasRole('guru')) {
        $menu = [
            ['label' => null, 'items' => [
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
    <!-- Nama aplikasi -->
    <a href="{{ route('dashboard') }}" class="flex h-[68px] shrink-0 items-center gap-2.5 border-b border-[#edf0ec] px-5">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#17a496] to-[#087d76] text-sm font-bold text-white shadow-sm shadow-teal-900/15">P</span>
        <span class="font-bold tracking-tight text-[#173f40]">Pribadi ID</span>
    </a>

    <!-- Menu -->
    <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5">
        @foreach ($menu as $group)
            <div>
                @if ($group['label'])
                    <p class="mb-2 px-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#839a99]">{{ $group['label'] }}</p>
                @endif

                <ul class="space-y-0.5">
                    @foreach ($group['items'] as [$label, $route, $pattern, $icon])
                        @php $active = request()->routeIs($pattern); @endphp
                        <li>
                            <a href="{{ route($route) }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition-colors {{ $active ? 'bg-[#e2f3ef] text-[#087e77]' : 'text-[#385657] hover:bg-[#f3f7f4] hover:text-[#173f40]' }}">
                                <x-icon :name="$icon" class="h-[18px] w-[18px] shrink-0 {{ $active ? 'text-[#07877f]' : 'text-[#426566]' }}" />
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <!-- Akun pengguna -->
    <div class="shrink-0 border-t border-[#e8ede9] p-3">
        <div class="mb-2 flex items-center gap-3 px-2 pt-1">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#dcece2] text-xs font-bold text-[#174c4a]">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}</span>
            <div class="min-w-0">
                <p class="truncate text-xs font-bold text-[#173f40]">{{ $user->name }}</p>
                <p class="text-[11px] capitalize text-[#789091]">{{ $role === 'guru' ? 'Guru BK' : $role }}</p>
                @if (\Illuminate\Support\Str::endsWith($user->email, '@dummy.test'))
                    <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#a16207]">Akun demo</p>
                @endif
            </div>
        </div>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs font-medium text-[#496465] hover:bg-[#f3f7f4]">
            <x-icon name="kunci" class="h-[18px] w-[18px] text-[#547576]" />
            Ganti Password
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-xs font-medium text-[#496465] hover:bg-[#f3f7f4]">
                <x-icon name="keluar" class="h-[18px] w-[18px] text-[#547576]" />
                Keluar
            </button>
        </form>
    </div>
</div>