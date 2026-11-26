<section>
    <header>
        <h2 class="text-lg font-bold text-[#174846]">Ubah password</h2>

        <p class="mt-1 text-sm leading-6 text-[#668080]">
            Gunakan password yang kuat untuk menjaga keamanan akunmu.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Password saat ini" class="text-[#315d5d]" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm focus:border-[#168b82] focus:ring-[#168b82]" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="Password baru" class="text-[#315d5d]" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm focus:border-[#168b82] focus:ring-[#168b82]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Konfirmasi password baru" class="text-[#315d5d]" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm focus:border-[#168b82] focus:ring-[#168b82]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="rounded-lg bg-[#0f9187] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#087b74] focus:ring-[#168b82]">Simpan password</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-[#24776e]"
                >Password berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
