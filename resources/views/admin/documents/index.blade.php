@extends('layouts.site')

@section('title', 'Kelola Dokumen')

@section('content')

<div class="relative min-h-screen overflow-hidden bg-white text-[#0A2540]">

    {{-- GRID BACKGROUND --}}
    <div class="pointer-events-none absolute inset-0 opacity-40"
         style="background-image: linear-gradient(rgba(10,37,64,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(10,37,64,0.06) 1px, transparent 1px); background-size: 26px 26px;">
    </div>

    <div class="relative z-10 mx-auto max-w-6xl px-5 py-14 sm:px-8 lg:px-12">

        {{-- HEADER --}}
        <div class="flex flex-wrap items-end justify-between gap-5 border-b border-[#0A2540] pb-8">

            <div>
                <x-back-button :href="route('admin.index')" label="Kembali ke Panel Admin" />

                <h1 class="mt-6 font-serif text-4xl font-normal tracking-tight text-[#0A2540] sm:text-5xl">
                    Kelola <span class="italic text-[#0870E0]">Dokumen</span>
                </h1>

                <p class="mt-3 text-sm leading-7 text-[#484848]">
                    Kelola seluruh dokumen pendukung akreditasi Program Studi Sistem Informasi.
                </p>
            </div>

            <a href="{{ route('admin.documents.create') }}"
               class="inline-flex min-h-11 items-center justify-center border border-[#F8B010] bg-[#F8B010] px-5 font-mono text-[10px] uppercase tracking-widest text-[#0A2540] transition duration-300 hover:border-[#0870E0] hover:bg-[#0870E0] hover:text-white">
                + Tambah Dokumen
            </a>

        </div>


        {{-- NOTIFIKASI --}}
        @if (session('status'))
            <p class="mt-7 border border-[#0870E0] bg-[#0870E0]/10 px-5 py-4 text-sm text-[#0A2540] backdrop-blur-sm"
               role="status">
                {{ session('status') }}
            </p>
        @endif


        {{-- FORM PENCARIAN DAN FILTER --}}
        <form method="GET"
              class="mt-8 grid gap-5 border-b border-[#D5DCE5] pb-7 sm:grid-cols-[1fr_260px_auto] sm:items-end">

            <div>
                <label for="q"
                       class="block font-mono text-[10px] uppercase tracking-[.2em] text-[#0A4FA8]">
                    Cari Dokumen
                </label>

                <input id="q"
                       name="q"
                       value="{{ request('q') }}"
                       class="mt-3 min-h-11 w-full border border-[#484848]/40 bg-white px-4 text-sm text-[#0A2540] placeholder:text-[#484848]/60 focus:border-[#0870E0] focus:outline-none"
                       placeholder="Judul dokumen">
            </div>

            <div>
                <label for="criterion_id"
                       class="block font-mono text-[10px] uppercase tracking-[.2em] text-[#0A4FA8]">
                    Kriteria
                </label>

                <select id="criterion_id"
                        name="criterion_id"
                        class="mt-3 min-h-11 w-full border border-[#484848]/40 bg-white px-3 text-sm text-[#0A2540] focus:border-[#0870E0] focus:outline-none">

                    <option value="" class="bg-white text-[#0A2540]">
                        Semua kriteria
                    </option>

                    @foreach ($criteria as $criterion)
                        <option value="{{ $criterion->id }}"
                                class="bg-white text-[#0A2540]"
                                @selected((string) request('criterion_id') === (string) $criterion->id)>
                            {{ $criterion->number }}. {{ $criterion->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <button type="submit"
                    class="min-h-11 border border-[#0870E0] bg-[#0870E0]/10 px-6 font-mono text-[10px] uppercase tracking-widest text-[#0870E0] transition duration-300 hover:bg-[#0870E0] hover:text-white">
                Filter ↗
            </button>

        </form>


        {{-- TABEL DOKUMEN --}}
        <div class="mt-7 overflow-x-auto border border-[#D5DCE5] bg-white shadow-xl shadow-[#0A2540]/10 backdrop-blur-md">

            <table class="w-full min-w-[760px] text-left">

                <thead class="bg-[#F4F6F8]">
                    <tr class="border-b border-[#0A2540] font-mono text-[10px] uppercase tracking-widest text-[#0A4FA8]">

                        <th class="py-5 pl-5 pr-4 font-medium">Judul Dokumen</th>
                        <th class="px-3 py-5 font-medium">Kriteria</th>
                        <th class="px-3 py-5 font-medium">Jenis / Tahun</th>
                        <th class="px-3 py-5 font-medium">Berkas</th>
                        <th class="py-5 pl-3 pr-5 text-center font-medium text-[#0A4FA8]">Aksi</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#D5DCE5]">

                    @forelse ($documents as $document)

                        <tr class="align-top transition duration-300 hover:bg-[#0870E0]/5">

                            <td class="py-5 pl-5 pr-4">
                                <p class="font-serif text-lg text-[#0A2540]">
                                    {{ $document->title }}
                                </p>

                                <p class="mt-2 font-mono text-[10px] text-[#484848]">
                                    Diunggah {{ $document->created_at->translatedFormat('d M Y') }}
                                </p>
                            </td>

                            <td class="px-3 py-5 text-sm text-[#484848]">
                                {{ str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT) }}
                                <span class="text-[#0870E0]">·</span>
                                {{ $document->criterion->name }}
                            </td>

                            <td class="px-3 py-5 text-sm text-[#484848]">
                                {{ $document->type }}

                                <span class="mt-2 block font-mono text-xs text-[#0A4FA8]">
                                    {{ $document->year }}
                                </span>
                            </td>

                            <td class="px-3 py-5 font-mono text-xs text-[#484848]">
                                {{ $document->size_label }}
                            </td>

                            <td class="whitespace-nowrap py-5 pl-3 pr-5 text-right">

                                {{-- LIHAT --}}
                                <a href="{{ route('documents.show', $document) }}"
                                   class="font-mono text-[10px] uppercase tracking-wider text-[#0870E0] underline-offset-4 transition hover:text-[#0A4FA8] hover:underline">
                                    Lihat ↗
                                </a>

                                {{-- UBAH --}}
                                <a href="{{ route('admin.documents.edit', $document) }}"
                                   class="ml-3 font-mono text-[10px] uppercase tracking-wider text-[#0A2540] underline-offset-4 transition hover:text-[#0870E0] hover:underline">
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
                                            class="font-mono text-[10px] uppercase tracking-wider text-[#B42318] underline-offset-4 transition hover:text-[#7A1B12] hover:underline">
                                        Hapus ✕
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="py-12 text-center">

                                <p class="font-serif text-xl text-[#0A2540]">
                                    Belum Ada Dokumen
                                </p>

                                <p class="mt-2 text-sm text-[#484848]">
                                    Tidak ada dokumen yang sesuai dengan pencarian.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="mt-8 text-[#0A2540]">
            {{ $documents->links() }}
        </div>

    </div>

</div>

@endsection