<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Website Kelas XI RPL 1')</title>

    @vite(['resources/css/public.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="public-page">

    {{-- NAVBAR --}}
    <nav class="navbar">
        <div class="container">

            <a href="{{ route('home') }}" class="navbar-brand">
                @if(!empty($siteSetting?->logo))
                    <img src="{{ asset('storage/' . $siteSetting->logo) }}" alt="Logo Kelas">
                @endif

                {{ $siteSetting->site_name ?? 'XI RPL 1' }}
            </a>

            <div class="navbar-menu">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">Tentang</a>
                <a href="{{ route('structure') }}">Struktur</a>
                <a href="{{ route('album') }}">Album</a>
                <a href="{{ route('member') }}">Anggota</a>
                <a href="{{ route('contact') }}">Kontak</a>
            </div>

        </div>
    </nav>

    {{-- KONTEN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer">
        <div class="container">
            <p>
                &copy; {{ date('Y') }}
                {{ $siteSetting->site_name ?? 'XI RPL 1' }}.
                All Rights Reserved.
            </p>
        </div>
    </footer>

    @stack('scripts')

</body>
</html>