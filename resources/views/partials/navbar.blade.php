@php
    $link = fn ($active) => $active
        ? 'text-cyan-200'
        : 'text-blue-100/80 hover:text-pink-300';
@endphp

<header class="fixed inset-x-0 top-0 z-[9999] m-0 w-full border-b border-cyan-300/30 bg-gradient-to-r from-[#08132f] via-[#0b1e49] to-[#155ca8] shadow-lg shadow-blue-950/30 backdrop-blur-md">

    <div class="mx-auto flex min-h-[76px] w-full max-w-7xl min-w-0 flex-col items-stretch justify-center gap-3 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-6 sm:px-8 sm:py-0 lg:px-12">

        {{-- BRAND --}}
        <a href="{{ route('home') }}" class="group flex max-w-full min-w-0 shrink-0 items-center gap-3">

            <img src="{{ asset('images/logo-.png') }}"
                alt="Logo Prodi Sistem Informasi"
                class="h-10 w-10 object-contain transition duration-300">

            <span class="flex min-w-0 flex-col leading-tight">
                <strong class="font-serif text-lg tracking-wide text-white">SISTEM INFORMASI</strong>
                <small class="mt-1 font-mono text-[9px] tracking-[.18em] text-cyan-200">
                    AKREDITASI · Universitas Trunojoyo Madura
                </small>
            </span>
        </a>

        {{-- NAVIGATION --}}
        <nav class="flex max-w-full min-w-0 flex-wrap items-center justify-start gap-x-4 gap-y-2 sm:justify-end sm:gap-x-8">

            <a href="{{ route('home') }}"
               class="font-mono text-[10px] uppercase tracking-wider transition-colors duration-300 {{ $link(request()->routeIs('home')) }}">
                Beranda
            </a>

            <a href="{{ route('profile') }}"
               class="font-mono text-[10px] uppercase tracking-wider transition-colors duration-300 {{ $link(request()->routeIs('profile')) }}">
                Profil
            </a>

            <a href="{{ route('criteria.index') }}"
               class="font-mono text-[10px] uppercase tracking-wider transition-colors duration-300 {{ $link(request()->routeIs('criteria.*', 'documents.*')) }}">
                Kriteria
            </a>

            @guest
                <a href="{{ route('login') }}"
                   class="font-mono text-[10px] uppercase tracking-wider transition-colors duration-300 {{ $link(request()->routeIs('login')) }}">
                    Masuk
                </a>
            @endguest

            {{-- ADMIN --}}
            @if (auth()->user()?->is_admin)
                <a href="{{ route('admin.index') }}"
                   class="border border-cyan-300/80 bg-cyan-300/10 px-4 py-3 font-mono text-[10px] uppercase tracking-wider text-cyan-100 transition duration-300 hover:border-pink-300 hover:bg-pink-300 hover:text-[#08132f]">
                    Panel Admin ↗
                </a>
            @else
                <a href="{{ route('admin.login') }}"
                   class="border border-cyan-300/80 bg-cyan-300/10 px-4 py-3 font-mono text-[10px] uppercase tracking-wider text-cyan-100 transition duration-300 hover:border-pink-300 hover:bg-pink-300 hover:text-[#08132f]">
                    Masuk Admin ↗
                </a>
            @endif

        </nav>

    </div>
</header>