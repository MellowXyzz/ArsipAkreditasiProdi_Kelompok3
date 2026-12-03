@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-cyan-200 px-1 pt-1 text-sm font-medium leading-5 text-cyan-100 transition duration-150 focus:outline-none'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-blue-100/70 transition duration-150 hover:border-pink-200 hover:text-pink-100 focus:border-cyan-200 focus:text-cyan-100 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
