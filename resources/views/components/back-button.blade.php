@props(['href', 'label' => 'Kembali ke Beranda'])

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'group inline-flex min-h-11 items-center gap-2 border border-[#0870E0]/60 bg-[#0870E0]/10 px-4 py-2.5 font-mono text-[10px] uppercase tracking-widest text-[#0A2540] backdrop-blur-sm transition duration-300 hover:border-[#0870E0] hover:bg-[#0870E0] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0870E0]']) }}>
    <span aria-hidden="true" class="transition-transform duration-300 group-hover:-translate-x-1">←</span>
    <span>{{ $label }}</span>
</a>