<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Beranda') | Arsip Akreditasi SI UTM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="m-0 min-h-screen font-sans text-white antialiased {{ request()->routeIs('home') ? 'bg-[linear-gradient(155deg,#070e3b_0%,#102c70_70%,#633b73_100%)]' : 'bg-[linear-gradient(180deg,#08132f_0%,#0b1e49_28%,#155ca8_52%,#6b9bc9_75%,#FF9FC7_100%)]' }}">

    {{-- NAVBAR PALING ATAS --}}
    @include('partials.navbar')

    {{-- KONTEN HALAMAN --}}
    <main class="w-full pt-[140px] sm:pt-[90px]">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

</body>
</html>
