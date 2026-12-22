@extends('layouts.public')

@section('title', 'Tentang - XI RPL 1')

@section('content')

{{-- HERO --}}
<section class="page-hero">
    <div class="container">
        <span>TENTANG KAMI</span>

        <h1>Mengenal XI RPL 1</h1>

        <p>
            Lebih dari sekadar teman sekelas, kami adalah keluarga
            yang tumbuh dan belajar bersama.
        </p>
    </div>
</section>

{{-- PROFIL KELAS --}}
<section class="about-section">

    <div class="container">

        <div class="about-heading">
            <span>PROFIL KELAS</span>

            <h2>{{ $classProfile->class_name ?? 'XI RPL 1' }}</h2>

            <p>
                {{ $classProfile->description ?? 'Kami merupakan keluarga besar XI RPL 1 yang terus belajar dan berkembang bersama.' }}
            </p>
        </div>

        <div class="about-grid">

            <div class="about-card">
                <span>01</span>
                <h3>Sejarah Kelas</h3>
                <p>{{ $classProfile->history ?? 'Informasi sejarah kelas belum tersedia.' }}</p>
            </div>

            <div class="about-card">
                <span>02</span>
                <h3>Visi</h3>
                <p>{{ $classProfile->vision ?? 'Informasi visi kelas belum tersedia.' }}</p>
            </div>

            <div class="about-card">
                <span>03</span>
                <h3>Misi</h3>
                <p>{{ $classProfile->mission ?? 'Informasi misi kelas belum tersedia.' }}</p>
            </div>

            <div class="about-card">
                <span>04</span>
                <h3>Motto Kelas</h3>
                <p>{{ $classProfile->motto ?? 'Informasi motto kelas belum tersedia.' }}</p>
            </div>

        </div>

        <div class="teacher-card">
            <span>WALI KELAS</span>

            <h3>
                {{ $classProfile->homeroom_teacher ?? 'Belum ditentukan' }}
            </h3>
        </div>

    </div>

</section>

@endsection