@extends('layouts.site')

@section('title', 'Panel Admin')

@section('content')

<div class="relative min-h-screen overflow-hidden bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)] text-white">

{{-- GRID BACKGROUND --}}
<div class="pointer-events-none absolute inset-0 opacity-40"
     style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
</div>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-5 py-14 sm:px-8 lg:px-12">

        {{-- TOMBOL KEMBALI --}}
        <x-back-button :href="route('home')" label="Kembali ke Beranda" class="mb-8" />

        {{-- HEADER ADMIN --}}
        <div class="flex flex-wrap items-center justify-between gap-6 border-b border-cyan-300/40 pb-8">

            <div>
                <p class="font-mono text-[10px] uppercase tracking-[.25em] text-cyan-200">
                    Administrasi / Arsip Digital
                </p>

                <h1 class="mt-4 font-serif text-4xl font-normal tracking-tight text-white sm:text-5xl">
                    Panel <span class="italic text-pink-300">Admin</span>
                </h1>

                <p class="mt-4 text-sm leading-7 text-blue-50/90 sm:text-base">
                    Kelola dokumen pendukung akreditasi Program Studi Sistem Informasi.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf

                <button
                    class="border border-pink-300/80 px-6 py-3 font-mono text-xs uppercase tracking-widest text-pink-200 transition duration-300 hover:bg-pink-300 hover:text-[#08132f]">
                    Keluar ↗
                </button>
            </form>

        </div>


        {{-- NOTIFIKASI --}}
        @if (session('status'))
            <div class="mt-7 border border-cyan-300/40 bg-cyan-300/10 px-5 py-4 text-sm text-white backdrop-blur-sm">
                {{ session('status') }}
            </div>
        @endif


        {{-- STATISTIK --}}
        <section class="group mt-10 border border-cyan-300/30 bg-white/10 p-6 shadow-lg shadow-blue-950/10 backdrop-blur-md transition duration-300 hover:bg-white/15">

            <div class="mb-5">
                <p class="font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">
                    Overview / 01
                </p>

                <h2 class="mt-2 font-serif text-2xl text-white">
                    Statistik <span class="italic text-cyan-200">Arsip</span>
                </h2>
            </div>

            <dl class="grid grid-cols-1 border border-cyan-300/30 bg-[#0b1e49]/20 sm:grid-cols-3">

                {{-- DOKUMEN --}}
                <div class="group border-b border-cyan-300/25 p-6 transition hover:bg-cyan-300/10 sm:border-b-0 sm:border-r">
                    <dt class="font-mono text-[10px] uppercase tracking-[.2em] text-blue-100/80">
                        01 / Total Dokumen
                    </dt>

                    <dd class="mt-3 font-serif text-4xl text-white transition group-hover:text-cyan-200">
                        {{ $documentCount }}
                    </dd>

                    <p class="mt-2 font-mono text-[9px] uppercase tracking-widest text-cyan-200">
                        Dokumen tersimpan
                    </p>
                </div>

                {{-- KRITERIA --}}
                <div class="group border-b border-cyan-300/25 p-6 transition hover:bg-cyan-300/10 sm:border-b-0 sm:border-r">
                    <dt class="font-mono text-[10px] uppercase tracking-[.2em] text-blue-100/80">
                        02 / Total Kriteria
                    </dt>

                    <dd class="mt-3 font-serif text-4xl text-white transition group-hover:text-cyan-200">
                        {{ $criteriaCount }}
                    </dd>

                    <p class="mt-2 font-mono text-[9px] uppercase tracking-widest text-cyan-200">
                        Kriteria akreditasi
                    </p>
                </div>

                {{-- ADMIN --}}
                <div class="group p-6 transition hover:bg-pink-300/10">
                    <dt class="font-mono text-[10px] uppercase tracking-[.2em] text-blue-100/80">
                        03 / Admin Aktif
                    </dt>

                    <dd class="mt-3 font-serif text-4xl text-white transition group-hover:text-pink-300">
                        {{ $adminCount }}
                    </dd>

                    <p class="mt-2 font-mono text-[9px] uppercase tracking-widest text-pink-200">
                        Administrator
                    </p>
                </div>

            </dl>

        </section>


        {{-- DOKUMEN TERBARU --}}
        <section class="mt-16">

            {{-- JUDUL DAN TOMBOL --}}
            <div class="flex flex-col justify-between gap-6 border-b border-cyan-300/40 pb-7 sm:flex-row sm:items-end">

                <div>
                    <p class="font-mono text-[9px] font-medium tracking-[.2em] text-cyan-200">
                        ARCHIVE / 02
                    </p>

                    <h2 class="mt-4 font-serif text-3xl font-normal text-white sm:text-4xl lg:text-5xl">
                        Dokumen
                        <em class="text-cyan-200">Terbaru</em>
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-blue-50/80">
                        Daftar dokumen pendukung akreditasi yang terakhir ditambahkan.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">

                    <a href="{{ route('admin.documents.index') }}"
                       class="inline-flex items-center justify-center border border-cyan-200/60 px-5 py-3 font-mono text-[10px] uppercase tracking-wider text-cyan-100 transition hover:bg-cyan-300 hover:text-[#08132f]">
                        Semua Dokumen ↗
                    </a>

                    <a href="{{ route('admin.documents.create') }}"
                       class="inline-flex items-center justify-center border border-pink-300 bg-pink-300 px-5 py-3 font-mono text-[10px] uppercase tracking-wider text-[#08132f] transition hover:bg-transparent hover:text-pink-200">
                        + Tambah Dokumen
                    </a>

                </div>

            </div>


            {{-- TABEL DOKUMEN --}}
            <div class="mt-7 overflow-x-auto border border-cyan-200/30 bg-white/10 shadow-lg shadow-blue-950/10 backdrop-blur-md">

                <table class="w-full min-w-[700px] text-left">

                    <thead class="bg-white/15">
                        <tr class="border-b border-cyan-200/30">

                            <th class="px-5 py-5 font-mono text-[10px] uppercase tracking-wider font-medium text-white">
                                Judul Dokumen
                            </th>

                            <th class="px-5 py-5 font-mono text-[10px] uppercase tracking-wider font-medium text-white">
                                Kriteria
                            </th>

                            <th class="px-5 py-5 font-mono text-[10px] uppercase tracking-wider font-medium text-white">
                                Tahun
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/15">

                        @forelse ($recentDocuments as $document)

                            <tr class="transition duration-300 hover:bg-cyan-300/10">

                                <td class="px-5 py-5">
                                    <span class="font-serif text-base text-white font-mono">
                                        {{ $document->title }}
                                    </span>
                                </td>

                                <td class="px-5 py-5">
                                    <span class="text-sm text-blue-50/90">
                                        {{ str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT) }}
                                        · {{ $document->criterion->name }}
                                    </span>
                                </td>

                                <td class="px-5 py-5">
                                    <span class="font-mono text-sm text-blue-50">
                                        {{ $document->year }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <p class="font-serif text-lg text-white">
                                        Belum ada dokumen
                                    </p>

                                    <p class="mt-2 text-sm text-blue-50/80">
                                        Silakan tambahkan dokumen akreditasi terlebih dahulu.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>


        {{-- ACCREDITATION STATUS --}}
        <section class="mt-14 border border-cyan-200/40 bg-gradient-to-r from-[#155ca8]/50 via-[#6b9bc9]/30 to-pink-300/20 p-6 shadow-lg shadow-blue-950/20 backdrop-blur-md sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-5">

                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-blue-900">
                        System Information
                    </p>

                    <h3 class="mt-3 font-serif text-2xl text-blue-900">
                        Accreditation <span class="italic text-blue-600">Status</span>
                    </h3>

                    <p class="mt-2 text-sm text-blue-900">
                        Sistem arsip akreditasi Program Studi Sistem Informasi UTM.
                    </p>
                </div>

                <div class="flex items-center gap-3 border border-blue-700 bg-blue/10 px-5 py-3">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-500 opacity-50"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-blue-700"></span>
                    </span>

                    <span class="font-mono text-[10px] uppercase tracking-widest text-blue-900">
                        System Active
                    </span>
                </div>

            </div>

        </section>

    </div>

</div>

@endsection