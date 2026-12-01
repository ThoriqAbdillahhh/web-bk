

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="mb-2 text-xs font-medium text-[#64748b]">Akun <span class="px-1.5 text-[#cbd5e1]">/</span> Keamanan</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#1e293b] sm:text-[28px]">Ganti password</h1>
            <p class="mt-1 text-sm text-[#475569]">Gunakan password yang kuat dan tidak mudah ditebak.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">
            <div class="rounded-2xl border border-[#e2e8f0] bg-white p-5 shadow-[0_2px_10px_rgba(27,71,65,0.03)] sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
    </div>
</x-app-layout>
