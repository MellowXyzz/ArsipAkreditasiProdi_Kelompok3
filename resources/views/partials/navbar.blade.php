@php
    $link = fn ($active) => $active
        ? 'text-cyan-200'
        : 'text-blue-100/80 hover:text-pink-300';
@endphp

<header class="fixed inset-x-0 top-0 z-[9999] m-0 w-full border-b border-cyan-300/30 bg-gradient-to-r from-[#08132f] via-[#0b1e49] to-[#155ca8] shadow-lg shadow-blue-950/30 backdrop-blur-md">

    <div class="mx-auto flex min-h-[76px] w-full max-w-7xl items-center justify-between gap-6 px-5 sm:px-8 lg:px-12">

        {{-- BRAND --}}
        <a href="{{ route('home') }}"
           class="group flex shrink-0 items-center gap-3">

            <span class="grid h-10 w-10 place-items-center rounded-full border border-cyan-300/80 bg-cyan-300/10 text-sm italic text-cyan-200 transition duration-300 group-hover:border-pink-300 group-hover:text-pink-300">
                SI
            </span>

            <span class="flex flex-col leading-tight">
                <strong class="font-serif text-lg tracking-wide text-white">
                    ARSIP
                </strong>

                <small class="mt-1 font-mono text-[9px] tracking-[.18em] text-cyan-200">
                    AKREDITASI · UTM
                </small>
            </span>
        </a>

        {{-- NAVIGATION --}}
        <nav class="flex flex-wrap items-center justify-end gap-x-5 gap-y-3 sm:gap-x-8">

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