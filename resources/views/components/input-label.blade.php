@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[#334155]']) }}>
    {{ $value ?? $slot }}
</label>
