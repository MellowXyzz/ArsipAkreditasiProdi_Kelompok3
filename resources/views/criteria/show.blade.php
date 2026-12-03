@extends('layouts.site')
@section('title', 'Kriteria '.$criterion->number)
@section('content')
<div class="mx-auto max-w-6xl px-6 pt-12 text-[#0A2540]">

  {{-- TOMBOL KEMBALI --}}
  <x-back-button :href="route('criteria.index')" label="Kembali ke Daftar Kriteria" class="mb-8" />

  <p class="font-mono text-sm text-[#484848]">
    <a href="{{ route('criteria.index') }}" class="underline underline-offset-4 hover:text-[#0870E0]">Kriteria</a> / {{ str_pad($criterion->number, 2, '0', STR_PAD_LEFT) }}
  </p>

  <div class="mt-4 flex flex-wrap items-baseline gap-x-8">
    <span class="font-mono text-7xl leading-none text-[#0870E0] md:text-9xl">{{ str_pad($criterion->number, 2, '0', STR_PAD_LEFT) }}</span>
    <h1 class="min-w-0 flex-1 basis-80 font-serif text-4xl font-semibold leading-tight md:text-5xl">{{ $criterion->name }}</h1>
  </div>

  @if ($criterion->number === 1)
    <section class="mt-12 border-t border-[#D5DCE5] pt-8">
      <div class="grid gap-8 lg:grid-cols-[200px_1fr]">
        <h2 class="font-mono text-sm uppercase tracking-widest text-[#0A4FA8]">Visi</h2>
        <p class="max-w-4xl font-serif text-2xl font-semibold leading-snug text-[#0A2540] md:text-3xl">
          Menjadi fakultas yang unggul berstandar internasional dalam mengembangkan keteknikan dan teknologi berbasis sumberdaya dan potensi lokal Madura pada tahun 2026.
        </p>
      </div>

      <div class="mt-10 grid gap-8 lg:grid-cols-[200px_1fr]">
        <h2 class="font-mono text-sm uppercase tracking-widest text-[#0A4FA8]">Misi</h2>
        <div>
          <p class="mb-5 max-w-3xl leading-relaxed">
            Visi Fakultas Teknik Universitas Trunojoyo Madura tersebut dijabarkan lebih lanjut dalam misi Fakultas Teknik Universitas Trunojoyo Madura sebagai berikut:
          </p>
          <ol class="max-w-4xl">
            <li class="flex gap-5 border-t border-[#D5DCE5] py-4 leading-relaxed">
              <span class="font-mono text-[#0870E0]">01</span>
              <span>Menyelenggarakan pendidikan tinggi Teknik sesuai standar akademik dengan mengedepankan pendekatan <em>problem based learning</em> guna menghasilkan lulusan yang memiliki kompetensi, profesional, berdaya saing dan berkarakter;</span>
            </li>
            <li class="flex gap-5 border-t border-[#D5DCE5] py-4 leading-relaxed">
              <span class="font-mono text-[#0870E0]">02</span>
              <span>Menyelenggarakan penelitian dan pengabdian kepada masyarakat untuk pengembangan bidang ilmu Teknik yang relevan dengan kebutuhan pembangunan nasional, regional, dan global yang berorientasi pada peningkatan kualitas kesejahteraan masyarakat dengan berbasis kearifan lokal dan potensi Madura (Pangan, Pariwisata dan Energi).</span>
            </li>
            <li class="flex gap-5 border-t border-[#D5DCE5] py-4 leading-relaxed">
              <span class="font-mono text-[#0870E0]">03</span>
              <span>Menyebarluaskan hasil penelitian dan pengabdian kepada masyarakat melalui publikasi dan implementasi guna mengembangkan kearifan lokal yang berkelanjutan;</span>
            </li>
            <li class="flex gap-5 border-y border-[#D5DCE5] py-4 leading-relaxed">
              <span class="font-mono text-[#0870E0]">04</span>
              <span>Menyelenggarakan tata kelola penyelenggaraan tri dharma yang terbuka, adil dan bertanggung jawab (<em>good governance</em>) untuk mewujudkan hubungan yang harmonis antar sivitas akademik Fakultas Teknik, alumni serta meningkatkan jejaring kerjasama di dalam maupun di luar negeri.</span>
            </li>
          </ol>
        </div>
      </div>

      <div class="mt-10 grid gap-8 lg:grid-cols-[200px_1fr]">
        <h2 class="font-mono text-sm uppercase tracking-widest text-[#0A4FA8]">Tujuan</h2>
        <div>
          <p class="mb-5 max-w-3xl leading-relaxed">
            Selaras dengan Misi Fakultas Teknik Universitas Trunojoyo Madura yang telah ditetapkan, maka tujuan Fakultas Teknik Universitas Trunojoyo Madura adalah:
          </p>
          <ol class="max-w-4xl">
            <li class="flex gap-5 border-t border-[#D5DCE5] py-3 leading-relaxed"><span class="font-mono text-[#0870E0]">01</span><span>Terwujudnya program studi di bidang teknik dan teknologi informasi yang berdaya saing internasional;</span></li>
            <li class="flex gap-5 border-t border-[#D5DCE5] py-3 leading-relaxed"><span class="font-mono text-[#0870E0]">02</span><span>Terwujudnya proses pembelajaran inovatif dan aplikatif dengan menggunakan teknologi terkini;</span></li>
            <li class="flex gap-5 border-t border-[#D5DCE5] py-3 leading-relaxed"><span class="font-mono text-[#0870E0]">03</span><span>Terwujudnya mahasiswa yang memiliki kompetensi unggul;</span></li>
            <li class="flex gap-5 border-t border-[#D5DCE5] py-3 leading-relaxed"><span class="font-mono text-[#0870E0]">04</span><span>Terwujudnya alumni yang profesional;</span></li>
            <li class="flex gap-5 border-y border-[#D5DCE5] py-3 leading-relaxed"><span class="font-mono text-[#0870E0]">05</span><span>Mengedepankan nilai-nilai Pancasila dan berakhlakul karimah.</span></li>
          </ol>
        </div>
      </div>
    </section>
  @endif

  {{-- Filter --}}
  <form method="GET" class="mt-12 flex flex-wrap items-end gap-x-8 gap-y-5 border-t border-[#D5DCE5] pt-6">
    <div class="flex flex-1 basis-64 flex-col">
      <label for="q" class="font-mono text-xs uppercase tracking-widest text-[#0A4FA8]">Cari</label>
      <input id="q" name="q" value="{{ request('q') }}" placeholder="Judul dokumen"
             class="min-h-11 border-0 border-b border-[#484848]/40 bg-transparent px-0 text-[#0A2540] placeholder:text-[#484848]/60 focus:border-b-2 focus:border-[#0870E0] focus:outline-none focus:ring-0">
    </div>
    <div class="flex w-44 flex-col">
      <label for="type" class="font-mono text-xs uppercase tracking-widest text-[#0A4FA8]">Jenis</label>
      <select id="type" name="type" class="min-h-11 border-0 border-b border-[#484848]/40 bg-white px-0 text-[#0A2540] focus:border-b-2 focus:border-[#0870E0] focus:outline-none focus:ring-0">
        <option value="">Semua</option>
        @foreach ($types as $t)
          <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
        @endforeach
      </select>
    </div>
    <div class="flex w-32 flex-col">
      <label for="year" class="font-mono text-xs uppercase tracking-widest text-[#0A4FA8]">Tahun</label>
      <select id="year" name="year" class="min-h-11 border-0 border-b border-[#484848]/40 bg-white px-0 text-[#0A2540] focus:border-b-2 focus:border-[#0870E0] focus:outline-none focus:ring-0">
        <option value="">Semua</option>
        @foreach ($years as $y)
          <option value="{{ $y }}" @selected((string) request('year') === (string) $y)>{{ $y }}</option>
        @endforeach
      </select>
    </div>
    <button class="min-h-11 border border-[#F8B010] bg-[#F8B010] px-6 font-mono text-[10px] uppercase tracking-wider text-[#0A2540] transition hover:border-[#0870E0] hover:bg-[#0870E0] hover:text-white">Terapkan</button>
  </form>

  {{-- Tabel buku besar --}}
  <div class="mt-8 overflow-x-auto">
    <table class="w-full min-w-[720px] text-left">
      <thead>
        <tr class="border-y border-[#0A2540] font-mono text-xs uppercase tracking-widest text-[#0A4FA8]">
          <th class="py-3 pr-4 font-normal">Judul dokumen</th>
          <th class="px-3 py-3 font-normal">Jenis</th>
          <th class="px-3 py-3 font-normal">Tahun</th>
          <th class="px-3 py-3 font-normal">Berkas</th>
          <th class="py-3 pl-3 text-right font-normal">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($documents as $d)
          <tr class="border-b border-[#D5DCE5] align-top">
            <td class="py-5 pr-4">
              <a href="{{ route('documents.show', $d) }}" class="font-serif text-xl font-semibold decoration-[#F8B010] decoration-2 underline-offset-4 hover:underline">{{ $d->title }}</a>
              <span class="mt-0.5 block font-mono text-xs text-[#484848]">Diunggah {{ $d->created_at->translatedFormat('d M Y') }}</span>
            </td>
            <td class="px-3 py-5 text-sm">{{ $d->type }}</td>
            <td class="px-3 py-5 font-mono text-sm">{{ $d->year }}</td>
            <td class="px-3 py-5 font-mono text-sm text-[#484848]">{{ $d->size_label }}</td>
            <td class="whitespace-nowrap py-5 pl-3 text-right text-sm font-semibold">
              <a href="{{ route('documents.show', $d) }}" class="text-[#0870E0] underline underline-offset-4 hover:text-[#0A4FA8]">Lihat →</a>
              <a href="{{ route('documents.download', $d) }}" class="ml-4 text-[#0870E0] underline underline-offset-4 hover:text-[#0A4FA8]">Unduh →</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="py-14 text-center text-[#484848]">Belum ada dokumen yang sesuai.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-8">{{ $documents->links() }}</div>
</div>
@endsection