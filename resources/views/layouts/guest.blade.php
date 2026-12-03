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
    <body class="min-h-screen bg-[#F4F6F8] font-sans text-[#0A2540] antialiased">
        <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12 sm:px-8">
            <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: linear-gradient(rgba(10,37,64,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(10,37,64,0.06) 1px, transparent 1px); background-size: 26px 26px;"></div>
            <div class="relative w-full max-w-md">
                <header class="mb-7 flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                        <img src="{{ asset('images/logo-.png') }}" alt="Logo Prodi Sistem Informasi" class="h-11 w-11 shrink-0 object-contain">
                        <span class="min-w-0">
                            <strong class="block font-serif text-lg leading-tight text-[#0A2540]">ARSIP AKREDITASI</strong>
                            <span class="mt-1 block font-mono text-[9px] uppercase tracking-[.16em] text-[#484848]">Sistem Informasi · UTM</span>
                        </span>
                    </a>
                    <a href="{{ route('home') }}" class="shrink-0 font-mono text-[9px] uppercase tracking-wider text-[#484848] transition hover:text-[#0870E0]">Beranda</a>
                </header>

                <section class="border border-[#D5DCE5] bg-white p-6 shadow-2xl shadow-[#0A2540]/10 backdrop-blur-md sm:p-8">
                    <p class="mb-6 border-b border-[#D5DCE5] pb-4 font-mono text-[9px] uppercase tracking-[.2em] text-[#0A4FA8]">Portal Akun / UTM</p>
                    {{ $slot }}
                </section>

                <p class="mt-6 text-center font-mono text-[9px] tracking-wider text-[#484848]">© {{ date('Y') }} ARSIP AKREDITASI SI UTM</p>
            </div>
        </main>
    </body>
</html>