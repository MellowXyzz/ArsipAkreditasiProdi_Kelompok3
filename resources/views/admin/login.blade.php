@extends('layouts.site')
@section('title', 'Masuk Admin')
@section('content')
<section class="mx-auto max-w-xl px-6 py-12 md:py-20">
  <x-back-button :href="route('home')" label="Kembali ke Beranda" class="mb-8" />

  <div class="border border-cyan-300/30 bg-[#0b1e49]/85 p-6 shadow-2xl shadow-blue-950/30 backdrop-blur-md sm:p-9">
    <p class="font-mono text-[10px] uppercase tracking-[.2em] text-cyan-200">Area terbatas / UTM</p>
    <h1 class="mt-4 font-serif text-4xl font-normal text-white md:text-5xl">Masuk Admin</h1>
    <p class="mt-4 leading-relaxed text-blue-100/75">Gunakan akun admin untuk mengelola arsip dokumen akreditasi.</p>

  <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 border-t border-cyan-200/25 pt-6">
    @csrf
    @if ($errors->any())
      <div class="mb-6 border-l-2 border-pink-200 bg-pink-200/10 px-4 py-3 text-sm text-pink-100" role="alert">
        {{ $errors->first() }}
      </div>
    @endif
    <label for="email" class="block font-mono text-[10px] uppercase tracking-widest text-cyan-100">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
      class="mt-2 min-h-12 w-full border border-white/20 bg-white/10 px-4 text-white placeholder:text-blue-100/50 focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/20">

    <label for="password" class="mt-6 block font-mono text-[10px] uppercase tracking-widest text-cyan-100">Kata sandi</label>
    <div x-data="{ visible: false }" class="relative mt-2">
      <input id="password" name="password" x-bind:type="visible ? 'text' : 'password'" required autocomplete="current-password"
        class="min-h-12 w-full border border-white/20 bg-white/10 px-4 pe-24 text-white focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300/20">
      <button type="button" x-on:click="visible = ! visible" x-bind:aria-pressed="visible.toString()"
        x-text="visible ? 'Sembunyikan' : 'Lihat'"
        class="absolute inset-y-0 end-3 my-auto h-10 px-2 font-mono text-[10px] uppercase tracking-wider text-cyan-200 transition hover:text-pink-200 focus:outline-none focus:ring-2 focus:ring-cyan-300">
      </button>
    </div>

    <label class="mt-5 flex items-center gap-3 text-sm text-blue-100/75">
      <input type="checkbox" name="remember" value="1" class="size-4 border-white/30 bg-white/10 text-cyan-200 focus:ring-cyan-300">
      Ingat saya
    </label>

    <div class="mt-6 flex justify-center">
      <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-theme="dark"></div>
    </div>
    @error('g-recaptcha-response')
      <p class="mt-3 text-center text-sm text-pink-200" role="alert">{{ $message }}</p>
    @enderror

    <button class="mt-7 min-h-12 w-full border border-cyan-200 bg-cyan-200 px-6 font-mono text-[10px] uppercase tracking-wider text-[#08132f] transition-colors hover:border-pink-200 hover:bg-pink-200">Masuk</button>
  </form>
  </div>
</section>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection