@extends('layouts.site')
@section('title', $document->exists ? 'Ubah Dokumen' : 'Tambah Dokumen')
@section('content')

<div class="relative isolate min-h-screen overflow-hidden bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)] text-white">

  {{-- GRID BACKGROUND --}}
  <div class="pointer-events-none absolute inset-0 -z-10 opacity-40"
       style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
  </div>

  {{-- GLOW DECORATION --}}
  <div class="pointer-events-none absolute -top-32 right-0 -z-10 h-96 w-96 rounded-full bg-cyan-300/20 blur-3xl"></div>
  <div class="pointer-events-none absolute bottom-0 left-0 -z-10 h-80 w-80 rounded-full bg-pink-300/20 blur-3xl"></div>

  <div class="mx-auto max-w-4xl px-6 pb-20 pt-18">

    {{-- HEADER --}}
    <a href="{{ route('admin.documents.index') }}"
       class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-cyan-200 transition hover:text-pink-200">
      <span>←</span> Kembali ke dokumen
    </a>

    <div class="mt-6">
      <p class="font-mono text-xs uppercase tracking-[0.3em] text-cyan-200">
        Manajemen Dokumen
      </p>

      <h1 class="mt-4 font-serif text-3xl font-semibold text-white md:text-5xl">
        {{ $document->exists ? 'Ubah Dokumen' : 'Tambah Dokumen' }}
      </h1>

      <div class="mt-5 h-1 w-20 rounded-full bg-pink-300"></div>

      <p class="mt-5 max-w-2xl font-serif text-sm leading-7 text-blue-50/85 md:text-base">
        Berkas yang diizinkan: PDF, Word, Excel, atau PowerPoint.
        Ukuran maksimal 20 MB.
      </p>
    </div>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
      <div class="mt-8 rounded-xl border border-red-300/40 border-l-4 border-l-red-400 bg-red-500/15 px-5 py-4 text-sm text-white backdrop-blur-md" role="alert">
        <p class="font-semibold text-red-100">Periksa kembali data berikut:</p>
        <ul class="mt-2 list-inside list-disc space-y-1 text-red-50">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- FORM --}}
    <form method="POST"
          action="{{ $document->exists ? route('admin.documents.update', $document) : route('admin.documents.store') }}"
          enctype="multipart/form-data"
          class="mt-9 grid gap-6 rounded-2xl border border-white/20 bg-[#08132f]/40 p-6 shadow-2xl shadow-[#08132f]/20 backdrop-blur-md sm:grid-cols-2 md:p-8">

      @csrf
      @if ($document->exists)
        @method('PUT')
      @endif

      <div class="sm:col-span-2">
        <label for="title" class="block font-serif text-xs uppercase tracking-widest text-cyan-200">
          Judul dokumen
        </label>
        <input id="title" name="title" value="{{ old('title', $document->title) }}" required maxlength="255"
               class="mt-3 min-h-12 w-full rounded-lg border border-white/20 bg-white/10 px-4 text-white placeholder:text-blue-100/50 transition focus:border-cyan-300 focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-cyan-300/20">
      </div>

      <div>
        <label for="criterion_id" class="block font-serif text-xs uppercase tracking-widest text-cyan-200">
          Kriteria
        </label>
        <select id="criterion_id" name="criterion_id" required
                class="mt-3 min-h-12 w-full rounded-lg border border-white/20 bg-[#10264d] px-4 text-white transition focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/20">
          <option value="" class="bg-[#10264d]">Pilih kriteria</option>
          @foreach ($criteria as $criterion)
            <option value="{{ $criterion->id }}" class="bg-[#10264d]" @selected((string) old('criterion_id', $document->criterion_id) === (string) $criterion->id)>{{ $criterion->number }}. {{ $criterion->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="type" class="block font-serif text-xs uppercase tracking-widest text-cyan-200">
          Jenis dokumen
        </label>
        <input id="type" name="type" value="{{ old('type', $document->type) }}" required maxlength="80"
               placeholder="Contoh: SK, Laporan, SOP"
               class="mt-3 min-h-12 w-full rounded-lg border border-white/20 bg-white/10 px-4 text-white font-serif placeholder:text-blue-100/50 transition focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/20">
      </div>

      <div>
        <label for="year" class="block font-serif text-xs uppercase tracking-widest text-cyan-200">
          Tahun dokumen
        </label>
        <input id="year" name="year" type="number" min="1900" max="2100"
               value="{{ old('year', $document->year) }}" required
               class="mt-3 min-h-12 w-full rounded-lg border border-white/20 bg-white/10 px-4 text-white transition focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/20">
      </div>

      <div>
        <label for="file" class="block font-serif text-xs uppercase tracking-widest text-cyan-200">
          {{ $document->exists ? 'Ganti berkas (opsional)' : 'Berkas dokumen' }}
        </label>
        <input id="file" name="file" type="file"
               accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
               {{ $document->exists ? '' : 'required' }}
               class="mt-3 block min-h-12 w-full rounded-lg border border-white/20 bg-white/10 text-sm text-blue-50 file:mr-4 file:min-h-12 file:border-0 file:bg-cyan-200 file:px-4 file:font-semibold file:text-[#08132f] hover:file:bg-pink-200">

        @if ($document->exists)
          <p class="mt-3 font-mono text-xs text-blue-100/70">
            Berkas saat ini: {{ $document->size_label }}
          </p>
        @endif
      </div>

      <div class="sm:col-span-2">
        <label for="description" class="block font-serif text-xs uppercase tracking-widest text-cyan-200">
          Deskripsi
        </label>
        <textarea id="description" name="description" rows="4" maxlength="5000"
                  class="mt-3 w-full rounded-lg border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-blue-100/50 transition focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/20">{{ old('description', $document->description) }}</textarea>
      </div>

      {{-- BUTTON --}}
      <div class="flex flex-wrap gap-3 border-t border-white/20 pt-6 sm:col-span-2">
        <button type="submit"
                class="inline-flex min-h-12 items-center justify-center rounded-lg bg-cyan-200 px-6 font-semibold text-[#08132f] shadow-lg shadow-cyan-950/20 transition hover:bg-pink-200 hover:shadow-pink-300/20">
          {{ $document->exists ? 'Simpan perubahan' : 'Simpan dokumen' }}
        </button>

        <a href="{{ route('admin.documents.index') }}"
           class="inline-flex min-h-12 items-center justify-center rounded-lg border border-white/30 px-6 font-semibold text-white transition hover:border-pink-200 hover:bg-white/10">
          Batal
        </a>
      </div>

    </form>
  </div>
</div>

@endsection