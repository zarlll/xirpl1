
@extends('layouts.public')

@section('title', 'XI RPL 1 - Website Kelas')

@section('content')

{{-- 1. HOME --}}
<section id="home" class="hero"
    style="background-image: url('{{ !empty($siteSetting?->hero_image) ? asset('storage/' . $siteSetting->hero_image) : '' }}');">

    <div class="container">
        <div class="hero-content">

            <p class="hero-subtitle hero-animate animate-1">
                WELCOME TO OUR CLASS WEBSITE
            </p>

            
            <h1 class="hero-title hero-animate animate-2">
                <span id="hero-typing">
                    {{ $siteSetting->hero_title ?? 'Welcome to XI RPL 1' }}
                </span>
            </h1>


            <p class="hero-description hero-animate animate-3">
                {{ $siteSetting->hero_subtitle ?? 'Tempat cerita, kebersamaan, dan perjalanan kami.' }}
            </p>

            <a href="#tentang" class="hero-button hero-animate animate-4">
                Kenali Kelas Kami
            </a>

        </div>
    </div>
</section>


{{-- 2. TENTANG KAMI --}}
<section id="tentang" class="about-section">
    <div class="container">

        <div class="section-heading" data-reveal>
            <span>TENTANG KAMI</span>

            <h2>
                {{ $classProfile->class_name ?? 'XI RPL 1' }}
            </h2>

            <p>
                {{ $classProfile->description ?? 'Kami adalah keluarga besar XI RPL 1 yang terus belajar dan berkembang bersama.' }}
            </p>
        </div>

        <div class="about-grid">

            @foreach([
                ['title' => 'Sejarah Kelas', 'text' => $classProfile->history ?? 'Informasi sejarah kelas belum tersedia.'],
                ['title' => 'Visi', 'text' => $classProfile->vision ?? 'Informasi visi kelas belum tersedia.'],
                ['title' => 'Misi', 'text' => $classProfile->mission ?? 'Informasi misi kelas belum tersedia.'],
                ['title' => 'Motto', 'text' => $classProfile->motto ?? 'Informasi motto kelas belum tersedia.']
            ] as $item)

                <div class="about-card"
                    data-reveal="zoom"
                    style="--reveal-delay: {{ $loop->index * 0.12 }}s;">

                    <span>0{{ $loop->iteration }}</span>
                    <h3>{{ $item['title'] }}</h3>
                    <p>{{ $item['text'] }}</p>

                </div>

            @endforeach

        </div>

        <div class="teacher-card" data-reveal>
            <span>WALI KELAS</span>
            <h3>{{ $classProfile->homeroom_teacher ?? 'Belum ditentukan' }}</h3>
        </div>

    </div>
</section>


{{-- 3. STRUKTUR KELAS --}}
<section id="struktur" class="structure-section">
    <div class="container">

        <div class="section-heading" data-reveal>
            <span>OUR TEAM</span>
            <h2>Struktur Kelas</h2>
            <p>Orang-orang yang bertanggung jawab dalam menjalankan organisasi kelas.</p>
        </div>

        <div class="structure-grid">
            @forelse($structures as $structure)

                <div class="structure-card"
                    data-reveal
                    style="--reveal-delay: {{ ($loop->index % 6) * 0.12 }}s;">

                    @if($structure->member?->photo)
                        <img
                            src="{{ asset('storage/' . $structure->member->photo) }}"
                            alt="{{ $structure->member->name }}"
                        >
                    @else
                        <div class="structure-placeholder">
                            {{ strtoupper(substr($structure->member?->name ?? '?', 0, 1)) }}
                        </div>
                    @endif

                    <div class="structure-content">
                        <span>{{ $structure->position }}</span>

                        <h3>
                            {{ $structure->member?->name ?? 'Anggota tidak tersedia' }}
                        </h3>

                        <p>
                            {{ $structure->description ?? '' }}
                        </p>
                    </div>

                </div>

            @empty
                <p>Struktur kelas belum tersedia.</p>
            @endforelse
        </div>

    </div>
</section>


{{-- 4. ALBUM --}}
<section id="album" class="album-section">
    <div class="container">

        <div class="section-heading" data-reveal>
            <span>OUR MEMORIES</span>
            <h2>Album Kelas</h2>
            <p>Kumpulan momen dan kenangan yang telah kami abadikan bersama.</p>
        </div>

        <div class="album-grid">
            @forelse($albums as $album)

                <div class="album-card"
                    role="button"
                    tabindex="0"
                    aria-label="Lihat semua foto {{ $album->title }}"
                    data-album-title="{{ $album->title }}"
                    data-album-photos="{{ $album->photos->map(fn($photo) => [
                        'url' => asset('storage/' . $photo->image),
                        'caption' => $photo->caption
                    ])->values()->toJson() }}"
                    data-reveal="zoom"
                    style="--reveal-delay: {{ ($loop->index % 6) * 0.12 }}s;">

                    <div class="album-image">
                        @if($album->photos->first())
                            <img
                                src="{{ asset('storage/' . $album->photos->first()->image) }}"
                                alt="{{ $album->title }}"
                            >
                        @else
                            <div class="album-empty">Belum ada foto</div>
                        @endif
                    </div>

                    <div class="album-content">
                        <h3>{{ $album->title }}</h3>

                        <p>
                            {{ $album->description ?? 'Dokumentasi kegiatan kelas XI RPL 1.' }}
                        </p>

                        <span class="album-view-text">
                            Lihat semua foto →
                        </span>
                    </div>

                </div>

            @empty
                <p>Belum ada album yang ditambahkan.</p>
            @endforelse
        </div>

    </div>
</section>


{{-- ALBUM PHOTO MODAL --}}
<div class="album-modal" id="albumModal" aria-hidden="true">

    <div class="album-modal-content">

        <div class="album-modal-header">
            <div>
                <span>OUR MEMORIES</span>
                <h2 id="albumModalTitle">Nama Album</h2>
            </div>

            <button type="button"
                class="album-modal-close"
                id="closeAlbumModal"
                aria-label="Tutup galeri">
                &times;
            </button>
        </div>

        <div class="album-modal-grid" id="albumModalGrid">
        </div>

    </div>

</div>



{{-- 5. ANGGOTA KELAS --}}
<section id="anggota" class="member-section">
    <div class="container">

        <div class="section-heading" data-reveal>
            <span>OUR FAMILY</span>
            <h2>Anggota Kelas</h2>
            <p>Mengenal seluruh keluarga besar XI RPL 1.</p>
        </div>

        <div class="member-grid">
            @forelse($members as $member)

                <div class="member-card"
                    data-reveal
                    style="--reveal-delay: {{ ($loop->index % 8) * 0.08 }}s;">

                    @if($member->photo)
                        <img
                            src="{{ asset('storage/' . $member->photo) }}"
                            alt="{{ $member->name }}"
                        >
                    @else
                        <div class="member-placeholder">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="member-content">
                        <span>NO. {{ $member->attendance_number }}</span>
                        <h3>{{ $member->name }}</h3>
                    </div>

                </div>

            @empty
                <p>Data anggota belum tersedia.</p>
            @endforelse
        </div>

        <div class="member-total" data-reveal>
            Total {{ $totalMembers }} siswa dan siswi
        </div>

    </div>
</section>

@endsection
