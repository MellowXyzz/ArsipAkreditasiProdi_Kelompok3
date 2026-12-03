<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Arsip Akreditasi SI UTM') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)] font-sans text-white antialiased">
        <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12 sm:px-8">
            <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;"></div>
            <div class="relative w-full max-w-md">
                <header class="mb-7 flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                        <img src="{{ asset('images/logo-.png') }}" alt="Logo Prodi Sistem Informasi" class="h-11 w-11 shrink-0 object-contain">
                        <span class="min-w-0">
                            <strong class="block font-serif text-lg leading-tight text-white">ARSIP AKREDITASI</strong>
                            <span class="mt-1 block font-mono text-[9px] uppercase tracking-[.16em] text-cyan-200">Sistem Informasi · UTM</span>
                        </span>
                    </a>
                    <a href="{{ route('home') }}" class="shrink-0 font-mono text-[9px] uppercase tracking-wider text-blue-100/75 transition hover:text-pink-300">Beranda</a>
                </header>

                <section class="border border-cyan-300/30 bg-[#0b1e49]/90 p-6 shadow-2xl shadow-blue-950/30 backdrop-blur-md sm:p-8">
                    <p class="mb-6 border-b border-cyan-200/20 pb-4 font-mono text-[9px] uppercase tracking-[.2em] text-cyan-200">Portal Akun / UTM</p>
                    {{ $slot }}
                </section>

                <p class="mt-6 text-center font-mono text-[9px] tracking-wider text-blue-100/55">© {{ date('Y') }} ARSIP AKREDITASI SI UTM</p>
            </div>
        </main>
    </body>
</html>
