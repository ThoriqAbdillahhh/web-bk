@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-xl border-[#cbd5e1] bg-[#f8fafc] text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500']) !!}>