@extends('layouts.app')
@section('title', 'Kriteria')
@section('content')
<div class="mx-auto max-w-6xl px-6 pt-16">
  <p class="font-mono text-sm uppercase tracking-widest text-forest">Kriteria</p>
  <h1 class="mt-4 font-serif text-5xl font-semibold leading-tight md:text-6xl">Sembilan Kriteria Akreditasi</h1>
  <p class="mt-4 max-w-2xl text-lg text-muted">Setiap kriteria memuat dokumen pendukung yang dapat dibuka dan diunduh siapa saja.</p>

  <div class="mt-12 border-b border-rule">
    @foreach ($criteria as $c)
      @include('partials.criterion-row', ['c' => $c, 'showDesc' => true])
    @endforeach
  </div>
</div>
@endsection