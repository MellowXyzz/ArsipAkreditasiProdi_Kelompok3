@extends('layouts.site')

@section('title', 'Panel Admin')

@section('content')

<div class="relative min-h-screen overflow-hidden bg-white text-[#0A2540]">

{{-- GRID BACKGROUND --}}
<div class="pointer-events-none absolute inset-0 opacity-40"
     style="background-image: linear-gradient(rgba(10,37,64,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(10,37,64,0.06) 1px, transparent 1px); background-size: 26px 26px;">
</div>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-5 py-14 sm:px-8 lg:px-12">

        {{-- TOMBOL KEMBALI --}}
        <x-back-button :href="route('home')" label="Kembali ke Beranda" class="mb-8" />

        {{-- HEADER ADMIN --}}
        <div class="flex flex-wrap items-center justify-between gap-6 border-b border-[#0A2540] pb-8">

            <div>
                <p class="font-mono text-[10px] uppercase tracking-[.25em] text-[#0A4FA8]">
                    Administrasi / Arsip Digital
                </p>

                <h1 class="mt-4 font-serif text-4xl font-normal tracking-tight text-[#0A2540] sm:text-5xl">
                    Panel <span class="italic text-[#0870E0]">Admin</span>
                </h1>

                <p class="mt-4 text-sm leading-7 text-[#484848] sm:text-base">
                    Kelola dokumen pendukung akreditasi Program Studi Sistem Informasi.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf

                <button
                    class="border border-[#0870E0] px-6 py-3 font-mono text-xs uppercase tracking-widest text-[#0870E0] transition duration-300 hover:bg-[#0870E0] hover:text-white">
                    Keluar ↗
                </button>
            </form>

        </div>


        {{-- NOTIFIKASI --}}
        @if (session('status'))
            <div class="mt-7 border border-[#0870E0] bg-[#0870E0]/10 px-5 py-4 text-sm text-[#0A2540] backdrop-blur-sm">
                {{ session('status') }}
            </div>
        @endif


        {{-- STATISTIK --}}
        <section class="group mt-10 border border-[#D5DCE5] bg-white p-6 shadow-lg shadow-[#0A2540]/10 backdrop-blur-md transition duration-300 hover:bg-[#F4F6F8]">

            <div class="mb-5">
                <p class="font-mono text-[10px] uppercase tracking-[.2em] text-[#0A4FA8]">
                    Overview / 01
                </p>

                <h2 class="mt-2 font-serif text-2xl text-[#0A2540]">
                    Statistik <span class="italic text-[#0870E0]">Arsip</span>
                </h2>
            </div>

            <dl class="grid grid-cols-1 border border-[#D5DCE5] bg-[#F4F6F8] sm:grid-cols-3">

                {{-- DOKUMEN --}}
                <div class="group border-b border-[#D5DCE5] p-6 transition hover:bg-[#0870E0]/10 sm:border-b-0 sm:border-r">
                    <dt class="font-mono text-[10px] uppercase tracking-[.2em] text-[#484848]">
                        01 / Total Dokumen
                    </dt>

                    <dd class="mt-3 font-serif text-4xl text-[#0A2540] transition group-hover:text-[#0870E0]">
                        {{ $documentCount }}
                    </dd>

                    <p class="mt-2 font-mono text-[9px] uppercase tracking-widest text-[#0A4FA8]">
                        Dokumen tersimpan
                    </p>
                </div>

                {{-- KRITERIA --}}
                <div class="group border-b border-[#D5DCE5] p-6 transition hover:bg-[#0870E0]/10 sm:border-b-0 sm:border-r">
                    <dt class="font-mono text-[10px] uppercase tracking-[.2em] text-[#484848]">
                        02 / Total Kriteria
                    </dt>

                    <dd class="mt-3 font-serif text-4xl text-[#0A2540] transition group-hover:text-[#0870E0]">
                        {{ $criteriaCount }}
                    </dd>

                    <p class="mt-2 font-mono text-[9px] uppercase tracking-widest text-[#0A4FA8]">
                        Kriteria akreditasi
                    </p>
                </div>

                {{-- ADMIN --}}
                <div class="group p-6 transition hover:bg-[#F8B010]/15">
                    <dt class="font-mono text-[10px] uppercase tracking-[.2em] text-[#484848]">
                        03 / Admin Aktif
                    </dt>

                    <dd class="mt-3 font-serif text-4xl text-[#0A2540] transition group-hover:text-[#0A4FA8]">
                        {{ $adminCount }}
                    </dd>

                    <p class="mt-2 font-mono text-[9px] uppercase tracking-widest text-[#0A4FA8]">
                        Administrator
                    </p>
                </div>

            </dl>

        </section>


        {{-- DOKUMEN TERBARU --}}
        <section class="mt-16">

            {{-- JUDUL DAN TOMBOL --}}
            <div class="flex flex-col justify-between gap-6 border-b border-[#0A2540] pb-7 sm:flex-row sm:items-end">

                <div>
                    <p class="font-mono text-[9px] font-medium tracking-[.2em] text-[#0A4FA8]">
                        ARCHIVE / 02
                    </p>

                    <h2 class="mt-4 font-serif text-3xl font-normal text-[#0A2540] sm:text-4xl lg:text-5xl">
                        Dokumen
                        <em class="text-[#0870E0]">Terbaru</em>
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-[#484848]">
                        Daftar dokumen pendukung akreditasi yang terakhir ditambahkan.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">

                    <a href="{{ route('admin.documents.index') }}"
                       class="inline-flex items-center justify-center border border-[#0870E0] px-5 py-3 font-mono text-[10px] uppercase tracking-wider text-[#0870E0] transition hover:bg-[#0870E0] hover:text-white">
                        Semua Dokumen ↗
                    </a>

                    <a href="{{ route('admin.documents.create') }}"
                       class="inline-flex items-center justify-center border border-[#F8B010] bg-[#F8B010] px-5 py-3 font-mono text-[10px] uppercase tracking-wider text-[#0A2540] transition hover:border-[#0870E0] hover:bg-[#0870E0] hover:text-white">
                        + Tambah Dokumen
                    </a>

                </div>

            </div>


            {{-- TABEL DOKUMEN --}}
            <div class="mt-7 overflow-x-auto border border-[#D5DCE5] bg-white shadow-lg shadow-[#0A2540]/10 backdrop-blur-md">

                <table class="w-full min-w-[700px] text-left">

                    <thead class="bg-[#F4F6F8]">
                        <tr class="border-b border-[#0A2540]">

                            <th class="px-5 py-5 font-mono text-[10px] uppercase tracking-wider font-medium text-[#0A4FA8]">
                                Judul Dokumen
                            </th>

                            <th class="px-5 py-5 font-mono text-[10px] uppercase tracking-wider font-medium text-[#0A4FA8]">
                                Kriteria
                            </th>

                            <th class="px-5 py-5 font-mono text-[10px] uppercase tracking-wider font-medium text-[#0A4FA8]">
                                Tahun
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#D5DCE5]">

                        @forelse ($recentDocuments as $document)

                            <tr class="transition duration-300 hover:bg-[#0870E0]/5">

                                <td class="px-5 py-5">
                                    <span class="font-serif text-base text-[#0A2540] font-mono">
                                        {{ $document->title }}
                                    </span>
                                </td>

                                <td class="px-5 py-5">
                                    <span class="text-sm text-[#484848]">
                                        {{ str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT) }}
                                        · {{ $document->criterion->name }}
                                    </span>
                                </td>

                                <td class="px-5 py-5">
                                    <span class="font-mono text-sm text-[#484848]">
                                        {{ $document->year }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <p class="font-serif text-lg text-[#0A2540]">
                                        Belum ada dokumen
                                    </p>

                                    <p class="mt-2 text-sm text-[#484848]">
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
        <section class="mt-14 border border-[#D5DCE5] bg-[#FEF3D6] p-6 shadow-lg shadow-[#0A2540]/10 backdrop-blur-md sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-5">

                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-[#0A2540]">
                        System Information
                    </p>

                    <h3 class="mt-3 font-serif text-2xl text-[#0A2540]">
                        Accreditation <span class="italic text-[#0870E0]">Status</span>
                    </h3>

                    <p class="mt-2 text-sm text-[#484848]">
                        Sistem arsip akreditasi Program Studi Sistem Informasi UTM.
                    </p>
                </div>

                <div class="flex items-center gap-3 border border-[#0870E0] bg-[#0870E0]/10 px-5 py-3">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#0870E0] opacity-50"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-[#0870E0]"></span>
                    </span>

                    <span class="font-mono text-[10px] uppercase tracking-widest text-[#0A2540]">
                        System Active
                    </span>
                </div>

            </div>

        </section>

    </div>

</div>

@endsection