@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[#315d5d]']) }}>
    {{ $value ?? $slot }}
</label>
