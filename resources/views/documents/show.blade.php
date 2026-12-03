@extends('layouts.site')

@section('title', $document->title)

@section('content')

<div class="relative min-h-screen overflow-hidden bg-white text-[#0A2540]">

    {{-- GRID BACKGROUND --}}
    <div class="pointer-events-none absolute inset-0 opacity-40"
         style="background-image: linear-gradient(rgba(8,112,224,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(8,112,224,0.05) 1px, transparent 1px); background-size: 26px 26px;">
    </div>

    <div class="relative z-10 mx-auto max-w-6xl px-5 pb-16 pt-28 sm:px-8 lg:px-12">

        {{-- TOMBOL KEMBALI --}}
        <x-back-button :href="route('criteria.show', $document->criterion)"
                       :label="'Kembali ke Kriteria '.str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT)"
                       class="mb-8" />

        {{-- BREADCRUMB --}}
        <p class="font-mono text-[10px] uppercase tracking-[.2em] text-[#484848]">
            <a href="{{ route('criteria.show', $document->criterion) }}"
               class="transition hover:text-[#0870E0]">
                Kriteria {{ str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT) }}
            </a>
            <span class="mx-2 text-[#0870E0]">/</span>
            <span class="text-[#484848]/70">Dokumen</span>
        </p>

        {{-- JUDUL DOKUMEN --}}
        <h1 class="mt-5 max-w-4xl font-serif text-3xl font-normal leading-tight text-[#0A2540] sm:text-4xl md:text-6xl">
            {{ $document->title }}
        </h1>

        <div class="mt-10 grid gap-8 border-t border-[#D5DCE5] pt-8 lg:grid-cols-[1fr_320px]">

            {{-- PRATINJAU --}}
            <div class="min-w-0">

                <div class="mb-4">
                    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-[#0A4FA8]">
                        Document Preview / 01
                    </p>
                    <h2 class="mt-2 font-serif text-2xl text-[#0A2540]">
                        Pratinjau <span class="italic text-[#0870E0]">Dokumen</span>
                    </h2>
                </div>

                @if (str_ends_with($document->file_path, '.pdf'))
                    <iframe
                        src="{{ route('documents.file', $document) }}"
                        title="Pratinjau {{ $document->title }}"
                        class="h-[680px] w-full border border-[#D5DCE5] bg-white shadow-xl shadow-[#0A2540]/10">
                    </iframe>
                @else
                    <div class="flex h-72 items-center justify-center border border-[#D5DCE5] bg-[#0870E0]/5 p-6 text-center text-sm leading-7 text-[#484848] backdrop-blur-md">
                        Pratinjau hanya tersedia untuk PDF. Silakan unduh dokumen.
                    </div>
                @endif

            </div>

            {{-- SIDEBAR --}}
            <aside class="flex flex-col gap-8">

                {{-- KARTU KATALOG --}}
                <div class="border border-[#D5DCE5] bg-white p-5 shadow-lg shadow-[#0A2540]/10 backdrop-blur-md">

                    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-[#0A4FA8]">
                        Archive Information / 02
                    </p>

                    <h2 class="mt-3 font-serif text-2xl text-[#0A2540]">
                        Kartu <span class="italic text-[#0870E0]">Katalog</span>
                    </h2>

                    @php
                        $meta = [
                            'Kriteria' => $document->criterion->number.'. '.$document->criterion->name,
                            'Jenis'    => $document->type,
                            'Tahun'    => $document->year,
                            'Format'   => $document->size_label,
                            'Diunggah' => $document->created_at->translatedFormat('d M Y'),
                        ];
                    @endphp

                    <dl class="mt-5 border-t border-[#D5DCE5] text-sm">

                        @foreach ($meta as $k => $v)
                            <div class="flex justify-between gap-4 border-b border-[#D5DCE5] py-3">
                                <dt class="font-mono text-xs text-[#484848]">
                                    {{ $k }}
                                </dt>

                                <dd class="text-right text-[#0A2540]">
                                    {{ $v }}
                                </dd>
                            </div>
                        @endforeach

                    </dl>

                    @if ($document->description)
                        <p class="mt-4 text-sm leading-7 text-[#484848]">
                            {{ $document->description }}
                        </p>
                    @endif

                    <a href="{{ route('documents.download', $document) }}"
                       class="mt-6 flex min-h-12 items-center justify-center border border-[#F8B010] bg-[#F8B010] px-4 font-mono text-[10px] uppercase tracking-widest text-[#0A2540] transition duration-300 hover:border-[#0870E0] hover:bg-[#0870E0] hover:text-white">
                        Unduh Dokumen →
                    </a>

                </div>

            </aside>

        </div>

    </div>

</div>

@endsection