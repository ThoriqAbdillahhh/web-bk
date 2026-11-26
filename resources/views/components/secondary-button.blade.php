<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-lg border border-[#d7e2dc] bg-white px-4 py-2.5 text-sm font-semibold text-[#315d5d] shadow-sm transition hover:bg-[#f3f7f4] focus:outline-none focus:ring-2 focus:ring-[#168b82] focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
