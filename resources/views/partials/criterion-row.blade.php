<a href="{{ route('criteria.show', $c) }}"
   class="group relative grid grid-cols-[auto_1fr] items-baseline gap-x-4 border-t border-cyan-300/25 px-3 py-5 transition-all duration-300 hover:bg-cyan-300/[0.08] sm:grid-cols-[auto_1fr_auto] sm:gap-x-8 sm:px-5">
    {{-- NOMOR KRITERIA --}}
    <span class="font-mono text-3xl font-medium text-cyan-300 transition duration-300 group-hover:text-pink-300 sm:text-5xl">
        {{ str_pad($c->number, 2, '0', STR_PAD_LEFT) }}
    </span>

    {{-- NAMA DAN DESKRIPSI --}}
    <span class="min-w-0">

        <span class="block font-serif text-xl font-normal leading-snug text-white decoration-pink-300 decoration-2 underline-offset-8 transition duration-300 group-hover:text-cyan-200 group-hover:underline sm:text-2xl">
            {{ $c->name }}
        </span>

        @if ($showDesc ?? false)
            <span class="mt-2 block max-w-2xl text-sm leading-7 text-blue-100/75">
                {{ $c->description }}
            </span>
        @endif

        {{-- JUMLAH DOKUMEN MOBILE --}}
        <span class="mt-2 block font-mono text-[10px] tracking-wider text-cyan-200/80 sm:hidden">
            {{ $c->documents_count }} DOKUMEN →
        </span>

    </span>

    {{-- JUMLAH DOKUMEN DESKTOP --}}
    <span class="hidden font-mono text-xs tracking-wider text-blue-100/70 transition duration-300 group-hover:text-pink-200 sm:block">
        {{ $c->documents_count }} DOKUMEN
        <span class="ml-2 text-pink-300 transition duration-300 group-hover:translate-x-1">↗</span>
    </span>

</a>