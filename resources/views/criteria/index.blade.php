@extends('layouts.site')
@section('title', 'Kriteria')
@section('content')

<div class="relative isolate min-h-screen overflow-hidden bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)] text-white">

  {{-- GRID BACKGROUND --}}
  <div class="pointer-events-none absolute inset-0 -z-10 opacity-40"
       style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
  </div>

  {{-- GLOW DECORATION --}}
  <div class="pointer-events-none absolute -top-32 right-0 -z-10 h-96 w-96 rounded-full bg-cyan-300/20 blur-3xl"></div>
  <div class="pointer-events-none absolute bottom-0 left-0 -z-10 h-80 w-80 rounded-full bg-pink-300/20 blur-3xl"></div>

  <div class="mx-auto max-w-6xl px-6 pb-20 pt-28">

    {{-- TOMBOL KEMBALI --}}
    <x-back-button :href="route('home')" label="Kembali ke Beranda" class="mb-8" />

    {{-- HEADER --}}
    <div class="mb-12 max-w-3xl">
      <p class="font-mono text-xs uppercase tracking-[0.3em] text-cyan-200">
        Kriteria Akreditasi
      </p>

      <h1 class="mt-5 font-serif text-3xl font-semibold leading-tight text-white md:text-5xl">
        Sembilan Kriteria Akreditasi
      </h1>

      <div class="mt-5 h-1 w-20 rounded-full bg-pink-300"></div>

      <p class="mt-6 max-w-2xl font-sans text-base leading-8 text-blue-50/85 md:text-lg">
        Setiap kriteria memuat dokumen pendukung yang dapat dibuka dan diunduh siapa saja.
        Temukan informasi dan dokumen akreditasi Program Studi Sistem Informasi melalui
        masing-masing kriteria berikut.
      </p>
    </div>

    {{-- DAFTAR KRITERIA --}}
    <div class="rounded-2xl border border-white/20 bg-[#08132f]/35 px-5 shadow-2xl shadow-[#08132f]/20 backdrop-blur-md md:px-8">
      <div class="border-b border-white/20">
        @foreach ($criteria as $c)
          @include('partials.criterion-row', ['c' => $c, 'showDesc' => true])
        @endforeach
      </div>
    </div>

  </div>
</div>

@endsection