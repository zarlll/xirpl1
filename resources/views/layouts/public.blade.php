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
    <a href="#home">Home</a>
    <a href="#tentang">Tentang</a>
    <a href="#struktur">Struktur</a>
    <a href="#album">Album</a>
    <a href="#anggota">Anggota</a>
    <a href="#kontak">Kontak</a>
</div>


        </div>
    </nav>

    {{-- KONTEN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    
<footer id="kontak" class="footer">
    <div class="container">

        <div class="footer-content">
            <span class="footer-label">GET IN TOUCH</span>

            <h2>Hubungi Kami</h2>

            <p>
                Temukan dan ikuti aktivitas XI RPL 1
                melalui media sosial kami.
            </p>

            <div class="footer-socials">

                @if($siteSetting?->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSetting->whatsapp) }}" target="_blank">
                        WhatsApp
                    </a>
                @endif

                @if($siteSetting?->github)
                    <a href="{{ $siteSetting->github }}" target="_blank">
                        GitHub
                    </a>
                @endif

                @if($siteSetting?->tiktok)
                    <a href="{{ $siteSetting->tiktok }}" target="_blank">
                        TikTok
                    </a>
                @endif

                @if($siteSetting?->instagram)
                    <a href="{{ $siteSetting->instagram }}" target="_blank">
                        Instagram
                    </a>
                @endif

            </div>
        </div>

        <div class="footer-bottom">
            <p>
                &copy; {{ date('Y') }}
                {{ $siteSetting->site_name ?? 'XI RPL 1' }}.
                All Rights Reserved.
            </p>
        </div>

    </div>
</footer>


    @stack('scripts')

</body>
</html>