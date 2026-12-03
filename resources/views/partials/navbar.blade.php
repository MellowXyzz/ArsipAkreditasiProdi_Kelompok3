@php
    $link = fn ($active) => $active
        ? 'text-[#0870E0]'
        : 'text-[#484848] hover:text-[#0870E0]';
@endphp

<header class="fixed inset-x-0 top-0 z-[9999] m-0 w-full border-b border-[#0870E0] bg-white shadow-lg shadow-[#0A2540]/10 backdrop-blur-md">

    <div class="mx-auto flex min-h-[76px] w-full max-w-7xl min-w-0 flex-col items-stretch justify-center gap-3 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-6 sm:px-8 sm:py-0 lg:px-12">

        {{-- BRAND --}}
        <a href="{{ route('home') }}" class="group flex max-w-full min-w-0 shrink-0 items-center gap-3">

            <img src="{{ asset('images/logo-.png') }}"
                alt="Logo Prodi Sistem Informasi"
                class="h-10 w-10 object-contain transition duration-300">

            <span class="flex min-w-0 flex-col leading-tight">
                <strong class="font-serif text-lg tracking-wide text-[#0A2540]">SISTEM INFORMASI</strong>
                <small class="mt-1 font-mono text-[9px] tracking-[.18em] text-[#484848]">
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

            <!-- @guest
                <a href="{{ route('login') }}"
                   class="font-mono text-[10px] uppercase tracking-wider transition-colors duration-300 {{ $link(request()->routeIs('login')) }}">
                    Masuk
                </a>
            @endguest -->

            {{-- ADMIN --}}
            @if (auth()->user()?->is_admin)
                <a href="{{ route('admin.index') }}"
                   class="border border-[#F8B010] bg-[#F8B010] px-4 py-3 font-mono text-[10px] uppercase tracking-wider text-[#0A2540] transition duration-300 hover:border-[#0870E0] hover:bg-[#0870E0] hover:text-white">
                    Panel Admin ↗
                </a>
            @else
                <a href="{{ route('admin.login') }}"
                   class="border border-[#F8B010] bg-[#F8B010] px-4 py-3 font-mono text-[10px] uppercase tracking-wider text-[#0A2540] transition duration-300 hover:border-[#0870E0] hover:bg-[#0870E0] hover:text-white">
                    Masuk Admin ↗
                </a>
            @endif

        </nav>

    </div>
</header>