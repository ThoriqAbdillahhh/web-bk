<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Login ke Sistem</h2>
        <p class="mt-1 text-xs text-slate-500">Akun siswa, guru BK, dan admin.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="space-y-1.5">
            <x-input-label for="email" value="Email" />
            <div class="relative">
                <x-icon name="profil" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <x-text-input id="email" class="block w-full rounded-lg border-slate-300 bg-slate-50 py-2.5 pl-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" type="email" name="email"
                          :value="old('email')" required autofocus autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-3 space-y-1.5">
            <x-input-label for="password" value="Password" />
            <div class="relative">
                <x-icon name="kunci" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <x-text-input id="password" class="block w-full rounded-lg border-slate-300 bg-slate-50 py-2.5 pl-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" type="password" name="password"
                          required autocomplete="current-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-3 flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                       class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500"
                       name="remember">
                <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-semibold text-blue-600 transition hover:text-blue-800" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <div class="mt-4">
            <x-primary-button class="w-full justify-center rounded-lg bg-blue-600 py-2.5 text-sm font-bold shadow-sm shadow-blue-900/15 hover:bg-blue-700 focus:ring-blue-500">
                Login
            </x-primary-button>
        </div>
    </form>

</x-guest-layout>