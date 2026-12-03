@extends('layouts.site')

@section('title', 'Beranda')

@section('content')

@php
    $stats = [
        [$documentCount, 'DOKUMEN'],
        [$criteria->count(), 'KRITERIA'],
        [config('prodi.stats.lecturers', 0), 'DOSEN TETAP'],
        [config('prodi.stats.students', 0), 'MAHASISWA AKTIF'],
    ];

    $previewCards = [
        [
            'number' => '01',
            'label' => 'VISI & MISI',
            'title' => 'ARAH|STRATEGIS',
            'symbol' => 'V∞',
            'criterion' => $criteria->first(),
            'class' => 'md:-rotate-6',
        ],
        [
            'number' => '07',
            'label' => 'PENELITIAN',
            'title' => 'LOCAL|KNOWLEDGE',
            'symbol' => '▥',
            'criterion' => $criteria->get(6),
            'class' => 'md:rotate-2',
        ],
        [
            'number' => '06',
            'label' => 'PENDIDIKAN',
            'title' => 'LEARNING|ECOSYSTEM',
            'symbol' => '◉',
            'criterion' => $criteria->get(5),
            'class' => 'md:rotate-6',
        ],
    ];
@endphp

<div class="relative overflow-hidden bg-white text-[#0A2540]">

    {{-- =====================================
        HERO SECTION
    ====================================== --}}

    <section class="relative isolate overflow-hidden border-b border-[#D5DCE5] bg-[#F4F6F8]">

        {{-- BLUEPRINT GRID --}}
        <div
            class="pointer-events-none absolute inset-0 -z-10 opacity-30"
            style="background-image: linear-gradient(rgba(10,37,64,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(10,37,64,0.06) 1px, transparent 1px); background-size: 26px 26px;">
        </div>

        {{-- BACKGROUND GLOW --}}
        <div class="pointer-events-none absolute left-1/2 top-1/3 -z-10 h-96 w-96 -translate-x-1/2 rounded-full bg-[#0870E0]/10 blur-[130px]"></div>

        <div class="mx-auto w-full max-w-[1440px] px-6 sm:px-10 lg:px-16">

            {{-- TOP INFORMATION --}}
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#D5DCE5] py-6 font-mono text-[9px] uppercase tracking-[.15em] text-[#484848] sm:text-[10px]">

                <span>
                    {{ config('prodi.faculty') }} /
                    {{ config('prodi.univ') }}
                </span>

                <span class="flex items-center gap-2 text-[#0A4FA8]">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-[#F8B010] shadow-[0_0_12px_#F8B010]"></span>
                    OPEN ARCHIVE · 2026
                </span>

            </div>

            {{-- HERO CONTENT --}}
            <div class="relative grid min-h-[760px] grid-cols-1 content-start gap-12 pb-12 pt-24 md:min-h-[690px] md:pb-48 md:pt-28 lg:min-h-[730px] lg:pt-32">

                {{-- YEAR DECORATION --}}
                <div class="pointer-events-none absolute right-4 top-16 hidden flex-col font-serif text-4xl italic leading-none text-[#0870E0] md:flex lg:right-16">
                    <span>20</span>
                    <span>26</span>
                </div>

                {{-- COORDINATES --}}
                <div class="pointer-events-none absolute bottom-36 left-0 hidden font-mono text-[9px] leading-relaxed text-[#484848] md:block">
                    UTM<br>
                    06°58′S<br>
                    112°32′E
                </div>

                {{-- MAIN TITLE --}}
                <div class="relative z-10 mx-auto w-full max-w-5xl text-center">

                    <p class="font-mono text-[10px] font-medium uppercase tracking-[.28em] text-[#0A4FA8] sm:text-xs">
                        PROGRAM STUDI SISTEM INFORMASI
                    </p>

                    <h1 class="mt-8 flex flex-wrap items-baseline justify-center gap-x-5 gap-y-3 font-serif text-5xl font-normal leading-[1.2] tracking-normal text-[#0A2540] sm:gap-x-7 sm:text-6xl lg:text-7xl xl:text-8xl">

                        <span class="italic text-[#0870E0]">Arsip</span>

                        <span>Akreditasi</span>

                        <span class="italic text-[#F8B010]">SI</span>

                    </h1>

                    <p class="mx-auto mt-7 max-w-2xl text-sm leading-8 tracking-wide text-[#484848] sm:text-base">
                        Jejak karya, bukti, dan capaian tridharma.
                        Terbuka untuk dijelajahi.
                    </p>

                    <a href="#daftar-isi"
                      class="group mt-8 inline-flex items-center gap-8 border border-[#0870E0] bg-[#0870E0] px-7 py-3.5 font-mono text-[10px] tracking-[.15em] text-white transition duration-300 hover:border-[#0A4FA8] hover:bg-[#0A4FA8] hover:text-white">

                        JELAJAHI ARSIP

                        <span class="text-lg text-white transition group-hover:translate-x-1 group-hover:translate-y-1">
                            ↘
                        </span>

                    </a>

                </div>

                {{-- PREVIEW CARDS --}}
                <div class="relative z-10 mx-auto grid w-full max-w-6xl grid-cols-1 gap-6 sm:grid-cols-2 md:absolute md:bottom-8 md:left-1/2 md:-translate-x-1/2 md:grid-cols-3 md:gap-12 lg:gap-16">

                    @foreach ($previewCards as $index => $card)

                        @if ($card['criterion'])

                            <a href="{{ route('criteria.show', $card['criterion']) }}"
                              class="group relative flex min-h-[165px] flex-col justify-between overflow-hidden border border-[#D5DCE5] bg-white p-5 shadow-xl shadow-[#0A2540]/10 backdrop-blur-md transition duration-300 hover:-translate-y-2 hover:border-[#F8B010] hover:bg-white hover:shadow-[#0870E0]/10 sm:min-h-[180px] md:min-h-[190px] md:p-6 {{ $card['class'] }}">

                                {{-- CARD GLOW --}}
                                <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-[#0870E0]/10 blur-2xl transition group-hover:bg-[#F8B010]/20"></div>

                                <span class="relative z-10 font-mono text-[9px] tracking-[.15em] text-[#0A4FA8]">
                                    {{ $card['number'] }} / {{ $card['label'] }}
                                </span>

                                <span class="absolute right-5 top-8 font-serif text-4xl italic text-[#0870E0]/40">
                                    {{ $card['symbol'] }}
                                </span>

                                <strong class="relative z-10 max-w-[85%] font-serif text-xl leading-[1.3] tracking-normal text-[#0A2540] sm:text-2xl">
                                    {{ str_replace('|', ' ', $card['title']) }}
                                </strong>

                                <span class="relative z-10 flex items-center justify-between gap-3 border-t border-[#D5DCE5] pt-4 font-mono text-[9px] tracking-wider text-[#484848]">

                                    {{ $card['criterion']->documents_count }} DOKUMEN

                                    <span class="text-lg text-[#0870E0] transition group-hover:translate-x-1 group-hover:-translate-y-1">
                                        ↗
                                    </span>

                                </span>

                            </a>

                        @endif

                    @endforeach

                </div>

                {{-- DECORATION --}}
                <span class="pointer-events-none absolute bottom-28 right-5 hidden text-4xl text-[#0870E0] md:block">
                    +
                </span>

            </div>

            {{-- HERO BOTTOM LINE --}}
            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#D5DCE5] py-6 font-mono text-[8px] tracking-[.15em] text-[#484848] sm:text-[9px]">

                <span>FAKULTAS TEKNIK · {{ config('prodi.univ') }}</span>

                <span class="hidden md:block">DOCUMENTING TOMORROW, TODAY</span>

                <a href="#daftar-isi" class="text-[#0A4FA8] transition hover:text-[#0870E0]">
                    SCROLL TO EXPLORE ↓
                </a>

            </div>

        </div>

    </section>


    {{-- =====================================
        STATISTICS
    ====================================== --}}

    <section class="relative overflow-hidden border-b border-[#0870E0] bg-[#0870E0]">

        {{-- BACKGROUND GRID --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.08]"
            style="background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 26px 26px;">
        </div>

        <div class="relative mx-auto grid w-full max-w-[1440px] grid-cols-2 px-6 sm:px-10 md:grid-cols-4 lg:px-16">

            @foreach ($stats as $index => [$value, $label])

                <div class="group relative flex min-h-32 flex-col justify-center gap-3 border-b border-r border-white/30 px-5 py-6 transition duration-300 hover:bg-white/10 sm:px-8 md:min-h-36 md:border-b-0 md:px-10">

                    <span class="absolute right-4 top-4 font-mono text-[9px] text-white/80">
                        0{{ $index + 1 }}
                    </span>

                    <span class="font-serif text-4xl leading-none tracking-normal text-white transition group-hover:text-[#F8B010] sm:text-5xl">
                        {{ str_pad((string) $value, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <span class="font-mono text-[8px] tracking-[.16em] text-white sm:text-[9px]">
                        {{ $label }}
                    </span>

                    <span class="absolute bottom-0 left-0 h-[2px] w-0 bg-[#F8B010] transition-all duration-500 group-hover:w-full"></span>

                </div>

            @endforeach

        </div>

    </section>


    {{-- =====================================
        TABLE OF CONTENTS
    ====================================== --}}

    <section id="daftar-isi" class="relative scroll-mt-8 overflow-hidden border-b border-[#D5DCE5] bg-white py-20 sm:py-24">

        {{-- BACKGROUND GRID --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.08]"
            style="background-image: linear-gradient(rgba(10,37,64,0.12) 1px, transparent 1px), linear-gradient(90deg, rgba(10,37,64,0.12) 1px, transparent 1px); background-size: 26px 26px;">
        </div>

        <div class="relative mx-auto w-full max-w-6xl px-6 sm:px-10">

            {{-- SECTION HEADING --}}
            <div class="mb-8 flex flex-col justify-between gap-5 border-b border-[#0A2540] pb-7 md:flex-row md:items-end">

                <div>
                    <p class="font-mono text-[9px] font-medium tracking-[.2em] text-[#0A4FA8]">
                        NAVIGASI / 01—{{ str_pad($criteria->count(), 2, '0', STR_PAD_LEFT) }}
                    </p>

                    <h2 class="mt-4 font-serif text-3xl font-normal text-[#0A2540] sm:text-4xl lg:text-5xl">
                        Table of
                        <em class="text-[#0870E0]">contents</em>
                    </h2>
                </div>

                <p class="max-w-xs text-xs leading-7 text-[#484848]">
                    Pilih kriteria untuk menelusuri dokumen
                    dan bukti pendukung akreditasi.
                </p>

            </div>

            {{-- CRITERIA LIST --}}
            <div class="divide-y divide-[#D5DCE5] border-b border-[#D5DCE5]">

                @forelse ($criteria as $c)

                    <a href="{{ route('criteria.show', $c) }}"
                      class="group grid grid-cols-[35px_1fr_45px_20px] items-center gap-3 px-2 py-5 transition duration-300 hover:bg-[#0870E0]/5 hover:px-5 sm:grid-cols-[55px_1fr_60px_25px] sm:gap-5 sm:py-6">

                        {{-- NUMBER --}}
                        <span class="font-mono text-[10px] tracking-wider text-[#0A4FA8]">
                            {{ str_pad($c->number, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        {{-- CRITERIA NAME --}}
                        <span class="font-serif text-sm text-[#0A2540] transition duration-300 group-hover:translate-x-1 group-hover:text-[#0870E0] sm:text-base lg:text-lg">
                            {{ $c->name }}
                        </span>

                        {{-- DOCUMENT COUNT --}}
                        <span class="text-right font-serif text-sm text-[#0870E0]">
                            {{ str_pad($c->documents_count, 2, '0', STR_PAD_LEFT) }}

                            <small class="mt-1 block font-mono text-[7px] tracking-[.15em] text-[#484848]">
                                FILES
                            </small>
                        </span>

                        {{-- ARROW --}}
                        <span class="text-right text-base text-[#0870E0] transition duration-300 group-hover:translate-x-1 group-hover:-translate-y-1">
                            ↗
                        </span>

                    </a>

                @empty

                    <div class="py-12 text-center font-mono text-xs tracking-wider text-[#484848]">
                        BELUM ADA DATA KRITERIA AKREDITASI.
                    </div>

                @endforelse

            </div>

            {{-- BOTTOM NOTE --}}
            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 font-mono text-[8px] tracking-[.15em] text-[#484848]">

                <span>ARSIP DIGITAL · SISTEM INFORMASI</span>

                <span>{{ str_pad($criteria->count(), 2, '0', STR_PAD_LEFT) }} KATEGORI TERSEDIA</span>

            </div>

        </div>

    </section>


    {{-- =====================================
        ACCREDITATION STATUS
    ====================================== --}}

    <section class="relative isolate overflow-hidden border-b border-[#D5DCE5] bg-[#FEF3D6] py-20 sm:py-24">

        {{-- BLUEPRINT GRID --}}
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.09]"
            style="background-image: linear-gradient(rgba(10,37,64,0.2) 1px, transparent 1px), linear-gradient(90deg, rgba(10,37,64,0.2) 1px, transparent 1px); background-size: 26px 26px;">
        </div>

        {{-- BACKGROUND GLOW --}}
        <div class="pointer-events-none absolute -right-20 top-10 -z-10 h-72 w-72 rounded-full bg-[#F8B010]/30 blur-[120px]"></div>

        <div class="mx-auto grid w-full max-w-6xl gap-12 px-6 sm:px-10 md:grid-cols-2 md:items-center lg:gap-20">

            {{-- LEFT CONTENT --}}
            <div>

                <div class="mb-6 flex items-center gap-3">

                    <span class="h-[2px] w-8 bg-[#0A2540]"></span>

                    <p class="font-mono text-[9px] tracking-[.2em] text-[#0A2540]">
                        STATUS / FAKULTAS TEKNIK
                    </p>

                </div>

                <h2 class="font-serif text-4xl font-normal leading-[1.2] text-[#0A2540] sm:text-5xl lg:text-6xl">
                    Built from<br>
                    <em class="text-[#0870E0]">local potential.</em>
                </h2>

                <p class="mt-7 max-w-md text-sm leading-8 text-[#484848]">
                    Dokumentasi dan transparansi menjadi bagian
                    dari komitmen Program Studi Sistem Informasi
                    dalam meningkatkan kualitas pendidikan.
                </p>

                <div class="mt-9 flex items-center gap-3 font-mono text-[9px] tracking-[.15em] text-[#0A2540]">

                    <span class="h-2 w-2 rounded-full bg-[#0870E0] shadow-[0_0_10px_#0870E0]"></span>

                    DIGITAL ACCREDITATION ARCHIVE

                </div>

            </div>

            {{-- RIGHT INFORMATION --}}
            <div class="relative border border-[#D5DCE5] bg-[#0A2540] p-5 shadow-xl shadow-[#0A2540]/20 backdrop-blur-md sm:p-7">

                {{-- PANEL HEADER --}}
                <div class="mb-5 flex items-center justify-between border-b border-white/25 pb-4">

                    <div>
                        <p class="font-mono text-[9px] tracking-[.16em] text-[#F8B010]">
                            ARCHIVE INFORMATION
                        </p>

                        <p class="mt-2 font-serif text-xl text-white">
                            Accreditation Data
                        </p>
                    </div>

                    <span class="font-serif text-3xl italic text-[#F8B010]">
                        SI
                    </span>

                </div>

                {{-- INFORMATION LIST --}}
                <dl class="divide-y divide-white/20">

                    @foreach (config('prodi.accreditation') as $label => $value)

                        <div class="flex items-center justify-between gap-5 py-5 transition hover:px-2">

                            <dt class="text-xs text-white/80 sm:text-sm">
                                {{ $label }}
                            </dt>

                            <dd class="max-w-[55%] text-right font-mono text-[10px] font-medium leading-6 text-[#F8B010] sm:text-xs">
                                {{ $value }}
                            </dd>

                        </div>

                    @endforeach

                </dl>

                {{-- PANEL FOOTER --}}
                <div class="mt-4 flex items-center justify-between border-t border-white/25 pt-4 font-mono text-[8px] tracking-[.15em] text-white/70">

                    <span>PRODI SISTEM INFORMASI</span>

                    <span>UTM · 2026</span>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection