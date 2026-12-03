<a href="{{ route('criteria.show', $c) }}"
   class="group relative grid grid-cols-[auto_1fr] items-baseline gap-x-4 border-t border-[#D5DCE5] px-3 py-5 transition-all duration-300 hover:bg-[#0870E0]/5 sm:grid-cols-[auto_1fr_auto] sm:gap-x-8 sm:px-5">
    {{-- NOMOR KRITERIA --}}
    <span class="font-mono text-3xl font-medium text-[#0870E0] transition duration-300 group-hover:text-[#0A4FA8] sm:text-5xl">
        {{ str_pad($c->number, 2, '0', STR_PAD_LEFT) }}
    </span>

    {{-- NAMA DAN DESKRIPSI --}}
    <span class="min-w-0">

        <span class="block font-serif text-xl font-normal leading-snug text-[#0A2540] decoration-[#F8B010] decoration-2 underline-offset-8 transition duration-300 group-hover:text-[#0870E0] group-hover:underline sm:text-2xl">
            {{ $c->name }}
        </span>

        @if ($showDesc ?? false)
            <span class="mt-2 block max-w-2xl text-sm leading-7 text-[#484848]">
                {{ $c->description }}
            </span>
        @endif

        {{-- JUMLAH DOKUMEN MOBILE --}}
        <span class="mt-2 block font-mono text-[10px] tracking-wider text-[#0A4FA8] sm:hidden">
            {{ $c->documents_count }} DOKUMEN →
        </span>

    </span>

    {{-- JUMLAH DOKUMEN DESKTOP --}}
    <span class="hidden font-mono text-xs tracking-wider text-[#484848] transition duration-300 group-hover:text-[#0870E0] sm:block">
        {{ $c->documents_count }} DOKUMEN
        <span class="ml-2 text-[#0870E0] transition duration-300 group-hover:translate-x-1">↗</span>
    </span>

</a>