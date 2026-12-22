@extends('layouts.public')

@section('title', 'Home - XI RPL 1')

@section('content')

<section class="hero"
    style="background-image: url('{{ $siteSetting && $siteSetting->hero_image ? asset('storage/' . $siteSetting->hero_image) : '' }}');">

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

@endsection