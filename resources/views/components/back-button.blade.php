@props(['href', 'label' => 'Kembali'])

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'group inline-flex min-h-11 items-center gap-2 border border-cyan-300/60 bg-cyan-300/10 px-4 py-2.5 font-mono text-[10px] uppercase tracking-widest text-cyan-100 backdrop-blur-sm transition duration-300 hover:border-pink-300 hover:bg-pink-300 hover:text-[#08132f] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-200']) }}>
    <span aria-hidden="true" class="transition-transform duration-300 group-hover:-translate-x-1">←</span>
    <span>{{ $label }}</span>
</a>
