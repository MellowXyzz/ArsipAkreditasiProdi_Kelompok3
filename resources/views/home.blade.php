@extends('layouts.app')
@section('content')

<section class="mx-auto max-w-6xl px-6 pb-12 pt-16 md:pt-24">
  <p class="font-mono text-sm uppercase tracking-widest text-forest">
    {{ config('prodi.faculty') }} · {{ config('prodi.univ') }}
  </p>
  <h1 class="mt-6 max-w-4xl font-serif text-5xl font-semibold leading-[1.05] tracking-tight md:text-7xl">
    Arsip Akreditasi Program Studi Sistem Informasi
  </h1>
  <p class="mt-6 max-w-xl text-lg leading-relaxed text-muted">
    Kumpulan dokumen dan bukti akreditasi, terbuka untuk siapa saja tanpa login.
  </p>

  <dl class="mt-10 flex flex-wrap gap-x-10 gap-y-3 border-t border-ink pt-4 font-mono text-sm">
    @foreach (config('prodi.accreditation') as $label => $value)
      <div class="flex gap-2"><dt class="text-muted">{{ $label }}:</dt><dd>{{ $value }}</dd></div>
    @endforeach
  </dl>
</section>

{{-- Statistik --}}
<section class="mx-auto max-w-6xl px-6">
  <div class="grid grid-cols-2 border-y border-ink md:grid-cols-4">
    @php
      $stats = [
        [$documentCount, 'dokumen'],
        [$criteria->count(), 'kriteria'],
        [config('prodi.stats.lecturers'), 'dosen tetap'],
        [config('prodi.stats.students'), 'mahasiswa aktif'],
      ];
    @endphp
    @foreach ($stats as [$value, $label])
      <div class="py-6 md:border-l md:border-rule md:pl-6 md:first:border-l-0 md:first:pl-0">
        <p class="font-mono text-4xl">{{ $value }}</p>
        <p class="mt-1 text-sm text-muted">{{ $label }}</p>
      </div>
    @endforeach
  </div>
</section>

{{-- Daftar isi --}}
<section class="mx-auto max-w-6xl px-6 pt-20">
  <div class="mb-8 flex items-end justify-between gap-6">
    <h2 class="font-serif text-4xl font-semibold md:text-5xl">Daftar Isi</h2>
    <p class="hidden max-w-xs text-right text-sm text-muted md:block">Sembilan kriteria akreditasi. Pilih satu untuk membuka dokumennya.</p>
  </div>
  <div class="border-b border-rule">
    @foreach ($criteria as $c)
      @include('partials.criterion-row', ['c' => $c])
    @endforeach
  </div>
</section>

{{-- Pengumuman --}}
<section class="mx-auto max-w-6xl px-6 pt-20">
  <h2 class="mb-6 font-serif text-3xl font-semibold">Pengumuman</h2>
  @php
    $news = [
      ['12 Nov 2026', 'Persiapan visitasi asesmen lapangan (contoh)'],
      ['05 Nov 2026', 'Pembaruan dokumen kurikulum 2024 (contoh)'],
      ['28 Okt 2026', 'Jadwal penyusunan LKPS dan laporan evaluasi diri (contoh)'],
    ];
  @endphp
  <ul class="border-b border-rule">
    @foreach ($news as [$date, $title])
      <li class="flex flex-wrap gap-x-8 gap-y-1 border-t border-rule py-4">
        <span class="w-28 flex-none font-mono text-sm text-muted">{{ $date }}</span>
        <span class="font-serif text-xl">{{ $title }}</span>
      </li>
    @endforeach
  </ul>
</section>
@endsection