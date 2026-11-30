@extends('layouts.site')

@section('title', 'Kelola Dokumen')

@section('content')

<div class="relative min-h-screen overflow-hidden bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)] text-white">

    {{-- GRID BACKGROUND --}}
    <div class="pointer-events-none absolute inset-0 opacity-40"
         style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
    </div>

    <div class="relative z-10 mx-auto max-w-6xl px-5 py-14 sm:px-8 lg:px-12">

        {{-- HEADER --}}
        <div class="flex flex-wrap items-end justify-between gap-5 border-b border-cyan-300/40 pb-8">

            <div>
                <a href="{{ route('admin.index') }}"
                   class="font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200 underline underline-offset-4 transition hover:text-pink-300">
                    ← Panel Admin
                </a>

                <h1 class="mt-4 font-serif text-4xl font-normal tracking-tight text-white sm:text-5xl">
                    Kelola <span class="italic text-pink-300">Dokumen</span>
                </h1>

                <p class="mt-3 text-sm leading-7 text-blue-50/80">
                    Kelola seluruh dokumen pendukung akreditasi Program Studi Sistem Informasi.
                </p>
            </div>

            <a href="{{ route('admin.documents.create') }}"
               class="inline-flex min-h-11 items-center justify-center border border-pink-300 bg-pink-300 px-5 font-mono text-[10px] uppercase tracking-widest text-[#08132f] transition duration-300 hover:bg-transparent hover:text-pink-200">
                + Tambah Dokumen
            </a>

        </div>


        {{-- NOTIFIKASI --}}
        @if (session('status'))
            <p class="mt-7 border border-cyan-300/40 bg-cyan-300/10 px-5 py-4 text-sm text-white backdrop-blur-sm"
               role="status">
                {{ session('status') }}
            </p>
        @endif


        {{-- FORM PENCARIAN DAN FILTER --}}
        <form method="GET"
              class="mt-8 grid gap-5 border-b border-cyan-300/30 pb-7 sm:grid-cols-[1fr_260px_auto] sm:items-end">

            <div>
                <label for="q"
                       class="block font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">
                    Cari Dokumen
                </label>

                <input id="q"
                       name="q"
                       value="{{ request('q') }}"
                       class="mt-3 min-h-11 w-full border border-cyan-200/30 bg-[#08132f]/40 px-4 text-sm text-white placeholder:text-blue-100/40 focus:border-cyan-300 focus:outline-none"
                       placeholder="Judul dokumen">
            </div>

            <div>
                <label for="criterion_id"
                       class="block font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">
                    Kriteria
                </label>

                <select id="criterion_id"
                        name="criterion_id"
                        class="mt-3 min-h-11 w-full border border-cyan-200/30 bg-[#08132f] px-3 text-sm text-white focus:border-cyan-300 focus:outline-none">

                    <option value="" class="bg-[#08132f] text-white">
                        Semua kriteria
                    </option>

                    @foreach ($criteria as $criterion)
                        <option value="{{ $criterion->id }}"
                                class="bg-[#08132f] text-white"
                                @selected((string) request('criterion_id') === (string) $criterion->id)>
                            {{ $criterion->number }}. {{ $criterion->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <button type="submit"
                    class="min-h-11 border border-cyan-200/60 bg-cyan-300/10 px-6 font-mono text-[10px] uppercase tracking-widest text-cyan-100 transition duration-300 hover:bg-cyan-300 hover:text-[#08132f]">
                Filter ↗
            </button>

        </form>


        {{-- TABEL DOKUMEN --}}
        <div class="mt-7 overflow-x-auto border border-cyan-300/30 bg-[#08132f]/50 shadow-xl shadow-blue-950/20 backdrop-blur-md">

            <table class="w-full min-w-[760px] text-left">

                <thead class="bg-[#08132f]/80">
                    <tr class="border-b border-cyan-300/40 font-mono text-[10px] uppercase tracking-widest text-cyan-200">

                        <th class="py-5 pl-5 pr-4 font-medium">Judul Dokumen</th>
                        <th class="px-3 py-5 font-medium">Kriteria</th>
                        <th class="px-3 py-5 font-medium">Jenis / Tahun</th>
                        <th class="px-3 py-5 font-medium">Berkas</th>
                        <th class="py-5 pl-3 pr-5 text-center font-medium text-pink-200">Aksi</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-cyan-200/15">

                    @forelse ($documents as $document)

                        <tr class="align-top transition duration-300 hover:bg-cyan-300/[0.08]">

                            <td class="py-5 pl-5 pr-4">
                                <p class="font-serif text-lg text-white">
                                    {{ $document->title }}
                                </p>

                                <p class="mt-2 font-mono text-[10px] text-blue-100/60">
                                    Diunggah {{ $document->created_at->translatedFormat('d M Y') }}
                                </p>
                            </td>

                            <td class="px-3 py-5 text-sm text-blue-100/85">
                                {{ str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT) }}
                                <span class="text-pink-300">·</span>
                                {{ $document->criterion->name }}
                            </td>

                            <td class="px-3 py-5 text-sm text-blue-100/85">
                                {{ $document->type }}

                                <span class="mt-2 block font-mono text-xs text-cyan-200/80">
                                    {{ $document->year }}
                                </span>
                            </td>

                            <td class="px-3 py-5 font-mono text-xs text-blue-100/70">
                                {{ $document->size_label }}
                            </td>

                            <td class="whitespace-nowrap py-5 pl-3 pr-5 text-right">

                                {{-- LIHAT --}}
                                <a href="{{ route('documents.show', $document) }}"
                                   class="font-mono text-[10px] uppercase tracking-wider text-cyan-200 underline-offset-4 transition hover:text-white hover:underline">
                                    Lihat ↗
                                </a>

                                {{-- UBAH --}}
                                <a href="{{ route('admin.documents.edit', $document) }}"
                                   class="ml-3 font-mono text-[10px] uppercase tracking-wider text-pink-200 underline-offset-4 transition hover:text-white hover:underline">
                                    Ubah ↗
                                </a>

                                {{-- HAPUS --}}
                                <form method="POST"
                                      action="{{ route('admin.documents.destroy', $document) }}"
                                      class="mt-2"
                                      onsubmit="return confirm('Hapus dokumen ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="font-mono text-[10px] uppercase tracking-wider text-red-300 underline-offset-4 transition hover:text-red-100 hover:underline">
                                        Hapus ✕
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="py-12 text-center">

                                <p class="font-serif text-xl text-white">
                                    Belum Ada Dokumen
                                </p>

                                <p class="mt-2 text-sm text-blue-100/70">
                                    Tidak ada dokumen yang sesuai dengan pencarian.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="mt-8 text-white">
            {{ $documents->links() }}
        </div>

    </div>

</div>

@endsection