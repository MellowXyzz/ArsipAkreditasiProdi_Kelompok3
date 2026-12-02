@extends('layouts.site')
@section('title', 'Masuk Admin')
@section('content')
<section class="mx-auto max-w-xl px-6 py-16 md:py-24">
  <x-back-button :href="route('home')" label="Kembali ke Beranda" class="mb-10" />

  <p class="font-mono text-sm uppercase tracking-widest text-forest">Area terbatas</p>
  <h1 class="mt-4 font-serif text-4xl font-semibold text-midnight md:text-5xl">Masuk Admin</h1>
  <p class="mt-4 leading-relaxed text-muted">Gunakan akun admin untuk mengelola arsip dokumen akreditasi.</p>

  <form method="POST" action="{{ route('admin.login.store') }}" class="mt-10 border-t border-ink pt-6">
    @csrf
    @if ($errors->any())
      <div class="mb-6 border-l-4 border-clay bg-clay/10 px-4 py-3 text-sm text-ink" role="alert">
        {{ $errors->first() }}
      </div>
    @endif
    <label for="email" class="block font-mono text-xs uppercase tracking-widest text-muted">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
      class="mt-2 min-h-12 w-full border border-rule bg-white/60 px-4 focus:border-midnight focus:outline-none focus:ring-2 focus:ring-midnight/20">

    <label for="password" class="mt-6 block font-mono text-xs uppercase tracking-widest text-muted">Kata sandi</label>
    <input id="password" name="password" type="password" required autocomplete="current-password"
      class="mt-2 min-h-12 w-full border border-rule bg-white/60 px-4 focus:border-midnight focus:outline-none focus:ring-2 focus:ring-midnight/20">

    <label class="mt-5 flex items-center gap-3 text-sm text-muted">
      <input type="checkbox" name="remember" value="1" class="size-4 accent-midnight">
      Ingat saya
    </label>
    <button class="mt-7 min-h-12 w-full bg-midnight px-6 font-semibold text-paper transition-colors hover:bg-forest">Masuk</button>
  </form>
</section>
@endsection