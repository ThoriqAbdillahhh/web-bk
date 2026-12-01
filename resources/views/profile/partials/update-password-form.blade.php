<section>
    <header>
        <h2 class="text-lg font-bold text-[#1e3a8a]">Ubah password</h2>

        <p class="mt-1 text-sm leading-6 text-[#475569]">
            Gunakan password yang kuat untuk menjaga keamanan akunmu.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Password saat ini" class="text-[#334155]" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="Password baru" class="text-[#334155]" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Konfirmasi password baru" class="text-[#334155]" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm focus:border-[#2563eb] focus:ring-[#2563eb]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="rounded-lg bg-[#2563eb] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d4ed8] focus:ring-[#2563eb]">Simpan password</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-[#1d4ed8]"
                >Password berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
