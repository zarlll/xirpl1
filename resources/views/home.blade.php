@extends('layouts.public')

@section('title', 'Home - XI RPL 1')

@section('content')

{{-- =====================================
     HERO SECTION
===================================== --}}
<section class="hero"
    style="background-image: url('{{ !empty($siteSetting?->hero_image) ? asset('storage/' . $siteSetting->hero_image) : '' }}');">

    <div class="container">
        <div class="hero-content">

            <p class="hero-subtitle">
                Welcome to Our Class Website
            </p>

            <h1 class="hero-title">
                {{ $siteSetting->hero_title ?? 'Welcome to XI RPL 1' }}
            </h1>

            <p class="hero-description">
                {{ $siteSetting->hero_subtitle ?? 'Tempat cerita, kebersamaan, dan perjalanan kami sebagai keluarga XI RPL 1.' }}
            </p>

            <a href="{{ route('about') }}" class="hero-button">
                Kenali Kelas Kami
            </a>

        </div>
    </div>

</section>


{{-- =====================================
     INFORMASI KELAS
===================================== --}}
<section class="class-info">

    <div class="container">

        <div class="section-heading">

            <span>Tentang Kami</span>

            <h2>Kenali Kelas Kami</h2>

            <p>
                {{ $classProfile->description ?? 'Selamat datang di website kelas XI RPL 1. Tempat kami belajar, berkembang, dan menciptakan kenangan bersama.' }}
            </p>

        </div>

        <div class="info-card">

            <h3 class="info-number">
                {{ $totalMembers }}
            </h3>

            <p class="info-label">
                Siswa dan Siswi XI RPL 1
            </p>

        </div>

    </div>

</section>


{{-- =====================================
     ALBUM TERBARU
===================================== --}}
<section class="album-section">

    <div class="container">

        <div class="section-heading">

            <span>Dokumentasi Kelas</span>

            <h2>Album Terbaru</h2>

            <p>
                Kumpulan momen dan kenangan yang telah kami abadikan bersama.
            </p>

        </div>

        <div class="album-grid">

            @forelse($albums as $album)

                <div class="album-card">

                    <div class="album-image">

                        @if($album->photos->first())

                            <img
                                src="{{ asset('storage/' . $album->photos->first()->image) }}"
                                alt="{{ $album->title }}"
                            >

                        @else

                            <div class="album-empty">
                                Belum ada foto
                            </div>

                        @endif

                    </div>

                    <div class="album-content">

                        <h3>
                            {{ $album->title }}
                        </h3>

                        <p>
                            {{ $album->description ?? 'Dokumentasi kegiatan kelas XI RPL 1.' }}
                        </p>

                        <a href="{{ route('album.show', $album->id) }}">
                            Lihat Album →
                        </a>

                    </div>

                </div>

            @empty

                <div class="album-empty-message">
                    Belum ada album yang ditambahkan.
                </div>

            @endforelse

        </div>

        @if($albums->count() > 0)

            <div class="album-more">
                <a href="{{ route('album') }}">
                    Lihat Semua Album
                </a>
            </div>

        @endif

    </div>

</section>


@endsection