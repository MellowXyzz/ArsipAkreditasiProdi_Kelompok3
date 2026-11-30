@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="mx-auto max-w-6xl px-6 pb-8 pt-16">
  <p class="font-mono text-sm uppercase tracking-widest text-forest">Profil</p>
  <h1 class="mt-4 font-serif text-5xl font-semibold leading-tight md:text-6xl">Program Studi Sistem Informasi</h1>

  <div class="mt-12 grid gap-12 border-t border-ink pt-10 lg:grid-cols-[1fr_320px]">
    {{-- Artikel --}}
    <article>
      <h2 class="font-mono text-sm uppercase tracking-widest text-muted">Sejarah singkat</h2>
      <p class="mt-4 max-w-2xl text-lg leading-8 first-letter:float-left first-letter:pr-3 first-letter:font-serif first-letter:text-7xl first-letter:font-semibold first-letter:leading-[0.8] first-letter:text-clay">
         Sebelum berdirinya Program Studi S-1 Sistem informasi berdiri pada tahun 2016, terdapat program studi D-3 Manajemen Informatika di UTM. S-1 Sistem Informasi didirikan untuk menjawab bagaimana cara menghubungkan bisnis dengan teknologi informasi. S1 Sistem Informasi UTM berdiri berdasarkan SK Menteri no. 78/KPT/I/2016 tepatnya pada 2 Maret 2016, berdasarkan LAKIP (Laporan Akuntabilitas Kinerja Instansi Pemerintahan) UTM tahun 2016.
      </p>
      <p class="mt-5 max-w-2xl text-lg leading-8">Program Studi Sarjana Sistem Informasi berada di bawah naungan Fakultas Teknik Universitas Trunojoyo Madura. Program Studi Sistem Informasi lebih berfokus pada pengintegrasian solusi berbasis teknologi informasi dengan proses bisnis untuk memenuhi kebutuhan informasi manajemen, yang memungkinkan tercapainya tujuan sebuah organisasi.</p>
    </article>

    {{-- Data ringkas --}}
    <aside>
      <h2 class="font-mono text-sm uppercase tracking-widest text-muted">Data ringkas</h2>
      <dl class="mt-4 border-t border-ink font-mono text-sm">
        @foreach (config('prodi.facts') as $k => $v)
          <div class="flex justify-between gap-4 border-b border-rule py-3">
            <dt class="text-muted">{{ $k }}</dt><dd class="text-right">{{ $v }}</dd>
          </div>
        @endforeach
      </dl>
    </aside>
  </div>

  {{-- Visi --}}
  <blockquote class="mt-20 border-y border-ink py-12">
    <p class="font-mono text-sm uppercase tracking-widest text-clay">Visi</p>
    <p class="mt-4 max-w-4xl font-serif text-3xl font-semibold leading-snug md:text-5xl">{{ config('prodi.vision') }}</p>
  </blockquote>

  {{-- Misi --}}
  <section class="mt-14 grid gap-8 md:grid-cols-[200px_1fr]">
    <h2 class="font-mono text-sm uppercase tracking-widest text-muted">Misi</h2>
    <ol class="max-w-3xl">
      @foreach (config('prodi.missions') as $i => $m)
        <li class="flex gap-6 border-t border-rule py-4 text-lg">
          <span class="font-mono text-clay">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><span>{{ $m }}</span>
        </li>
      @endforeach
    </ol>
  </section>

  {{-- Profil lulusan --}}
  <section class="mt-14 grid gap-8 md:grid-cols-[200px_1fr]">
    <h2 class="font-mono text-sm uppercase tracking-widest text-muted">Profil lulusan</h2>
    <div class="grid gap-x-10 sm:grid-cols-2">
      @foreach (config('prodi.profiles') as $p)
        <div class="border-t border-rule py-4">
          <p class="font-serif text-xl font-semibold">{{ $p['name'] }}</p>
          <p class="mt-1 text-muted">{{ $p['desc'] }}</p>
        </div>
      @endforeach
    </div>
  </section>
</div>
@endsection