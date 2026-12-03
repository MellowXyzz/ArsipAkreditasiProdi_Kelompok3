@extends('layouts.site')
@section('title', 'Profil')
@section('content')

<div class="relative isolate overflow-hidden bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)] text-white">

  {{-- GRID BACKGROUND --}}
  <div class="pointer-events-none absolute inset-0 -z-10 opacity-40"
       style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
  </div>

  {{-- GLOW DECORATION --}}
  <div class="pointer-events-none absolute -right-32 top-20 -z-10 h-96 w-96 rounded-full bg-cyan-300/20 blur-[110px]"></div>
  <div class="pointer-events-none absolute -left-32 bottom-20 -z-10 h-96 w-96 rounded-full bg-pink-300/20 blur-[110px]"></div>

  <div class="mx-auto max-w-6xl px-6 pb-16 pt-24">

    {{-- TOMBOL KEMBALI --}}
    <x-back-button :href="route('home')" label="Kembali ke Beranda" class="mb-8" />

    {{-- HEADER --}}
    <p class="font-mono text-xs uppercase tracking-[0.3em] text-cyan-200">
      Profil Program Studi
    </p>

    <h1 class="mt-3 max-w-4xl font-serif text-3xl font-semibold leading-tight text-white md:text-5xl">
      Program Studi
      <span class="text-pink-200">Sistem Informasi</span>
    </h1>

    <div class="mt-10 grid gap-10 border-t border-cyan-200/30 pt-8 lg:grid-cols-[1fr_320px]">

      {{-- Artikel --}}
      <article>
        <h2 class="font-mono text-xs uppercase tracking-widest text-cyan-200">
          Sejarah Singkat
        </h2>

        <p class="mt-4 max-w-2xl font-sans text-base leading-8 text-blue-50/95 first-letter:float-left first-letter:pr-3 first-letter:font-serif first-letter:text-8xl first-letter:font-semibold first-letter:leading-[0.9] first-letter:text-pink-400">
          Sebelum berdirinya Program Studi S-1 Sistem informasi berdiri pada tahun 2016, terdapat program studi D-3 Manajemen Informatika di UTM. S-1 Sistem Informasi didirikan untuk menjawab bagaimana cara menghubungkan bisnis dengan teknologi informasi. S1 Sistem Informasi UTM berdiri berdasarkan SK Menteri no. 78/KPT/I/2016 tepatnya pada 2 Maret 2016, berdasarkan LAKIP (Laporan Akuntabilitas Kinerja Instansi Pemerintahan) UTM tahun 2016.
        </p>

        <p class="mt-4 max-w-2xl font-sans text-base leading-8 text-blue-50/90">
          Program Studi Sarjana Sistem Informasi berada di bawah naungan Fakultas Teknik Universitas Trunojoyo Madura. Program Studi Sistem Informasi lebih berfokus pada pengintegrasian solusi berbasis teknologi informasi dengan proses bisnis untuk memenuhi kebutuhan informasi manajemen, yang memungkinkan tercapainya tujuan sebuah organisasi.
        </p>
      </article>

      {{-- Data ringkas --}}
      <aside class="h-fit rounded-2xl border border-cyan-200/30 bg-[#08132f]/55 p-5 shadow-xl shadow-[#08132f]/20 backdrop-blur-md">
        <h2 class="font-mono text-xs uppercase tracking-widest text-blue-300">
          Data Ringkas
        </h2>

        <dl class="mt-4 border-t border-cyan-200/25 font-mono text-xs">
          @foreach (config('prodi.facts') as $k => $v)
            <div class="flex justify-between gap-4 border-b border-cyan-200/20 py-3">
              <dt class="text-blue-200">{{ $k }}</dt>
              <dd class="text-right font-semibold text-white">{{ $v }}</dd>
            </div>
          @endforeach
        </dl>
      </aside>
    </div>

    {{-- Visi --}}
    <blockquote class="mt-16 rounded-2xl border-y border-cyan-200/30 bg-[#08132f]/45 px-6 py-9 shadow-xl backdrop-blur-sm md:px-9">
      <p class="font-mono text-xs uppercase tracking-widest text-pink-200">
        Visi
      </p>

      <p class="mt-4 max-w-4xl font-serif text-xl font-semibold leading-relaxed text-white md:text-md">
        Pada tahun 2030 menjadi program studi Sistem Informasi dengan lulusan yang unggul dan berdaya saing dalam bidang bisnis cerdas berbasis potensi Madura
      </p>
    </blockquote>

    {{-- Misi --}}
    <section class="mt-12 grid gap-6 md:grid-cols-[180px_1fr]">
      <h2 class="font-mono text-xs uppercase tracking-widest text-cyan-200">
        Misi
      </h2>

      <ol class="max-w-3xl font-sans">
        @foreach (config('prodi.missions') as $i => $m)
          <li class="flex gap-5 border-t border-cyan-200/25 py-4 text-sm leading-7 text-blue-50 transition duration-300 hover:bg-cyan-300/[0.07] md:text-base">
            <span class="font-mono text-xs font-semibold text-white">
              {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
            </span>
            <span>{{ $m }}</span>
          </li>
        @endforeach
      </ol>
    </section>

    {{-- Profil lulusan --}}
    <section class="mt-12 grid gap-6 md:grid-cols-[180px_1fr]">
      <h2 class="font-mono text-xs uppercase tracking-widest text-blue-800">
        Profil Lulusan
      </h2>

      <div class="grid gap-x-10 sm:grid-cols-2">
        @foreach (config('prodi.profiles') as $p)
          <div class="border-t border-cyan-200/25 py-4 transition duration-300 hover:border-pink-300">
            <p class="font-serif text-lg font-semibold text-blue-600">
              {{ $p['name'] }}
            </p>

            <p class="mt-2 font-sans text-sm leading-7 text-blue-900/80">
              {{ $p['desc'] }}
            </p>
          </div>
        @endforeach
      </div>
    </section>

  </div>
</div>

@endsection