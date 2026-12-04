@extends('layouts.site')
@section('title', $document->exists ? 'Ubah Dokumen' : 'Tambah Dokumen')
@section('content')

<div class="relative isolate min-h-screen overflow-hidden bg-white text-[#0A2540]">

  {{-- GRID BACKGROUND --}}
  <div class="pointer-events-none absolute inset-0 -z-10 opacity-40"
       style="background-image: linear-gradient(rgba(10,37,64,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(10,37,64,0.06) 1px, transparent 1px); background-size: 26px 26px;">
  </div>

  {{-- GLOW DECORATION --}}
  <div class="pointer-events-none absolute -top-32 right-0 -z-10 h-96 w-96 rounded-full bg-[#0870E0]/10 blur-3xl"></div>
  <div class="pointer-events-none absolute bottom-0 left-0 -z-10 h-80 w-80 rounded-full bg-[#F8B010]/20 blur-3xl"></div>

  <div class="mx-auto max-w-4xl px-6 pb-20 pt-18">

    {{-- HEADER --}}
    <x-back-button :href="route('admin.documents.index')" label="Kembali ke Kelola Dokumen" />

    <div class="mt-6">
      <p class="font-mono text-xs uppercase tracking-[0.3em] text-[#0A4FA8]">
        Manajemen Dokumen
      </p>

      <h1 class="mt-4 font-serif text-3xl font-semibold text-[#0A2540] md:text-5xl">
        {{ $document->exists ? 'Ubah Dokumen' : 'Tambah Dokumen' }}
      </h1>

      <div class="mt-5 h-1 w-20 rounded-full bg-[#F8B010]"></div>

      <p class="mt-5 max-w-2xl font-serif text-sm leading-7 text-[#484848] md:text-base">
        Berkas yang diizinkan: PDF, Word, Excel, atau PowerPoint.
        Ukuran maksimal 4,5 MB.
      </p>
    </div>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
      <div class="mt-8 rounded-xl border border-[#B42318]/40 border-l-4 border-l-[#B42318] bg-[#B42318]/10 px-5 py-4 text-sm text-[#0A2540] backdrop-blur-md" role="alert">
        <p class="font-semibold text-[#B42318]">Periksa kembali data berikut:</p>
        <ul class="mt-2 list-inside list-disc space-y-1 text-[#7A1B12]">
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
          class="mt-9 grid gap-6 rounded-2xl border border-[#D5DCE5] bg-white p-6 shadow-2xl shadow-[#0A2540]/10 backdrop-blur-md sm:grid-cols-2 md:p-8">

      @csrf
      @if ($document->exists)
        @method('PUT')
      @endif

      <div class="sm:col-span-2">
        <label for="title" class="block font-serif text-xs uppercase tracking-widest text-[#0A4FA8]">
          Judul dokumen
        </label>
        <input id="title" name="title" value="{{ old('title', $document->title) }}" required maxlength="255"
               class="mt-3 min-h-12 w-full rounded-lg border border-[#484848]/40 bg-white px-4 text-[#0A2540] placeholder:text-[#484848]/60 transition focus:border-[#0870E0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0870E0]/20">
      </div>

      <div>
        <label for="criterion_id" class="block font-serif text-xs uppercase tracking-widest text-[#0A4FA8]">
          Kriteria
        </label>
        <select id="criterion_id" name="criterion_id" required
                class="mt-3 min-h-12 w-full rounded-lg border border-[#484848]/40 bg-white px-4 text-[#0A2540] transition focus:border-[#0870E0] focus:outline-none focus:ring-2 focus:ring-[#0870E0]/20">
          <option value="" class="bg-white text-[#0A2540]">Pilih kriteria</option>
          @foreach ($criteria as $criterion)
            <option value="{{ $criterion->id }}" class="bg-white text-[#0A2540]" @selected((string) old('criterion_id', $document->criterion_id) === (string) $criterion->id)>{{ $criterion->number }}. {{ $criterion->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="type" class="block font-serif text-xs uppercase tracking-widest text-[#0A4FA8]">
          Jenis dokumen
        </label>
        <input id="type" name="type" value="{{ old('type', $document->type) }}" required maxlength="80"
               placeholder="Contoh: SK, Laporan, SOP"
               class="mt-3 min-h-12 w-full rounded-lg border border-[#484848]/40 bg-white px-4 text-[#0A2540] font-serif placeholder:text-[#484848]/60 transition focus:border-[#0870E0] focus:outline-none focus:ring-2 focus:ring-[#0870E0]/20">
      </div>

      <div>
        <label for="year" class="block font-serif text-xs uppercase tracking-widest text-[#0A4FA8]">
          Tahun dokumen
        </label>
        <input id="year" name="year" type="number" min="1900" max="2100"
               value="{{ old('year', $document->year) }}" required
               class="mt-3 min-h-12 w-full rounded-lg border border-[#484848]/40 bg-white px-4 text-[#0A2540] transition focus:border-[#0870E0] focus:outline-none focus:ring-2 focus:ring-[#0870E0]/20">
      </div>

      <div>
        <label for="file" class="block font-serif text-xs uppercase tracking-widest text-[#0A4FA8]">
          {{ $document->exists ? 'Ganti berkas (opsional)' : 'Berkas dokumen' }}
        </label>
        <input id="file" name="file" type="file"
               accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
               {{ $document->exists ? '' : 'required' }}
               class="mt-3 block min-h-12 w-full rounded-lg border border-[#484848]/40 bg-white text-sm text-[#484848] file:mr-4 file:min-h-12 file:border-0 file:bg-[#F8B010] file:px-4 file:font-semibold file:text-[#0A2540] hover:file:bg-[#0870E0] hover:file:text-white">

        @if ($document->exists)
          <p class="mt-3 font-mono text-xs text-[#484848]">
            Berkas saat ini: {{ $document->size_label }}
          </p>
        @endif
      </div>

      <div class="sm:col-span-2">
        <label for="description" class="block font-serif text-xs uppercase tracking-widest text-[#0A4FA8]">
          Deskripsi
        </label>
        <textarea id="description" name="description" rows="4" maxlength="5000"
                  class="mt-3 w-full rounded-lg border border-[#484848]/40 bg-white px-4 py-3 text-[#0A2540] placeholder:text-[#484848]/60 transition focus:border-[#0870E0] focus:outline-none focus:ring-2 focus:ring-[#0870E0]/20">{{ old('description', $document->description) }}</textarea>
      </div>

      {{-- BUTTON --}}
      <div class="flex flex-wrap gap-3 border-t border-[#D5DCE5] pt-6 sm:col-span-2">
        <button type="submit"
                class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#F8B010] px-6 font-semibold text-[#0A2540] shadow-lg shadow-[#F8B010]/20 transition hover:bg-[#0870E0] hover:text-white hover:shadow-[#0870E0]/20">
          {{ $document->exists ? 'Simpan perubahan' : 'Simpan dokumen' }}
        </button>

        <a href="{{ route('admin.documents.index') }}"
           class="inline-flex min-h-12 items-center justify-center rounded-lg border border-[#484848]/40 px-6 font-semibold text-[#0A2540] transition hover:border-[#0870E0] hover:bg-[#0870E0]/5">
          Batal
        </a>
      </div>

    </form>
  </div>
</div>

@endsection