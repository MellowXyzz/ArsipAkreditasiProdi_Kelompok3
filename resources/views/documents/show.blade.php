@extends('layouts.site')

@section('title', $document->title)

@section('content')

<div class="relative min-h-screen overflow-hidden bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)] text-white">

    {{-- GRID BACKGROUND --}}
    <div class="pointer-events-none absolute inset-0 opacity-40"
         style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
    </div>

    <div class="relative z-10 mx-auto max-w-6xl px-5 pb-16 pt-28 sm:px-8 lg:px-12">

        {{-- TOMBOL KEMBALI --}}
        <x-back-button :href="route('criteria.show', $document->criterion)"
                       :label="'Kembali ke Kriteria '.str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT)"
                       class="mb-8" />

        {{-- BREADCRUMB --}}
        <p class="font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">
            <a href="{{ route('criteria.show', $document->criterion) }}"
               class="transition hover:text-pink-300">
                Kriteria {{ str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT) }}
            </a>
            <span class="mx-2 text-pink-300">/</span>
            <span class="text-blue-100/70">Dokumen</span>
        </p>

        {{-- JUDUL DOKUMEN --}}
        <h1 class="mt-5 max-w-4xl font-serif text-3xl font-normal leading-tight text-white sm:text-4xl md:text-6xl">
            {{ $document->title }}
        </h1>

        <div class="mt-10 grid gap-8 border-t border-cyan-300/40 pt-8 lg:grid-cols-[1fr_320px]">

            {{-- PRATINJAU --}}
            <div class="min-w-0">

                <div class="mb-4">
                    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">
                        Document Preview / 01
                    </p>
                    <h2 class="mt-2 font-serif text-2xl text-white">
                        Pratinjau <span class="italic text-cyan-200">Dokumen</span>
                    </h2>
                </div>

                @if (str_ends_with($document->file_path, '.pdf'))
                    <iframe
                        src="{{ route('documents.file', $document) }}"
                        title="Pratinjau {{ $document->title }}"
                        class="h-[680px] w-full border border-cyan-300/40 bg-white shadow-xl shadow-blue-950/20">
                    </iframe>
                @else
                    <div class="flex h-72 items-center justify-center border border-cyan-300/40 bg-white/10 p-6 text-center text-sm leading-7 text-blue-50/80 backdrop-blur-md">
                        Pratinjau hanya tersedia untuk PDF. Silakan unduh dokumen.
                    </div>
                @endif

            </div>

            {{-- SIDEBAR --}}
            <aside class="flex flex-col gap-8">

                {{-- KARTU KATALOG --}}
                <div class="border border-cyan-300/30 bg-white/10 p-5 shadow-lg shadow-blue-950/10 backdrop-blur-md">

                    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">
                        Archive Information / 02
                    </p>

                    <h2 class="mt-3 font-serif text-2xl text-white">
                        Kartu <span class="italic text-pink-300">Katalog</span>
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

                    <dl class="mt-5 border-t border-cyan-300/30 text-sm">

                        @foreach ($meta as $k => $v)
                            <div class="flex justify-between gap-4 border-b border-white/15 py-3">
                                <dt class="font-mono text-xs text-blue-100/70">
                                    {{ $k }}
                                </dt>

                                <dd class="text-right text-white">
                                    {{ $v }}
                                </dd>
                            </div>
                        @endforeach

                    </dl>

                    @if ($document->description)
                        <p class="mt-4 text-sm leading-7 text-blue-50/80">
                            {{ $document->description }}
                        </p>
                    @endif

                    <a href="{{ route('documents.download', $document) }}"
                       class="mt-6 flex min-h-12 items-center justify-center border border-pink-300 bg-pink-300 px-4 font-mono text-[10px] uppercase tracking-widest text-[#08132f] transition duration-300 hover:bg-transparent hover:text-pink-200">
                        Unduh Dokumen →
                    </a>

                </div>

                {{-- DOKUMEN TERKAIT --}}
                <div class="border border-cyan-300/30 bg-white/10 p-5 shadow-lg shadow-blue-950/10 backdrop-blur-md">

                    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">
                        Related Archive / 03
                    </p>

                    <h2 class="mt-3 font-serif text-xl text-white">
                        Dokumen <span class="italic text-cyan-200">Lainnya</span>
                    </h2>

                    <ul class="mt-5 border-t border-cyan-300/30">

                        @foreach ($related as $r)
                            <li class="border-b border-white/15">
                                <a href="{{ route('documents.show', $r) }}"
                                   class="flex min-h-12 items-center justify-between gap-3 py-3 font-serif text-base text-blue-50/90 transition duration-300 hover:text-pink-200">
                                    <span>{{ $r->title }}</span>
                                    <span class="font-mono text-xs text-cyan-200">↗</span>
                                </a>
                            </li>
                        @endforeach

                    </ul>

                </div>

            </aside>

        </div>

    </div>

</div>

@endsection