@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-xl border-[#d7e2dc] bg-[#f7f8f4] text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500']) !!}>