@php
    $link = fn ($active) => 'inline-flex min-h-11 items-center underline-offset-8 hover:underline decoration-clay decoration-2 '
        .($active ? 'underline font-semibold' : '');
@endphp
<header class="border-b border-ink">
  <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-8 gap-y-2 px-6 py-3">
    <a href="{{ route('home') }}" class="font-serif text-xl font-semibold tracking-tight">Arsip Akreditasi SI</a>
    <nav class="flex flex-wrap items-center gap-x-6 text-[15px]">
      <a href="{{ route('home') }}" class="{{ $link(request()->routeIs('home')) }}">Beranda</a>
      <a href="{{ route('profile') }}" class="{{ $link(request()->routeIs('profile')) }}">Profil</a>
      <a href="{{ route('criteria.index') }}" class="{{ $link(request()->routeIs('criteria.*', 'documents.*')) }}">Kriteria</a>
      <a href="/admin/login" class="inline-flex min-h-11 items-center font-mono text-sm text-muted underline underline-offset-4 hover:text-clay">Masuk Admin</a>
    </nav>
  </div>
</header>