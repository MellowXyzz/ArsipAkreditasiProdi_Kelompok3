@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-cyan-200 bg-cyan-200/10 py-2 pe-4 ps-3 text-start text-base font-medium text-cyan-100 transition duration-150 focus:outline-none'
            : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-medium text-blue-100/70 transition duration-150 hover:border-pink-200 hover:bg-white/5 hover:text-pink-100 focus:border-cyan-200 focus:bg-white/5 focus:text-cyan-100 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
