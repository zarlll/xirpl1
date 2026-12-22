@extends('admin.layouts.app')

@section('header', 'Pengaturan Website')

@section('content')

<div style="background:white; padding:24px; border-radius:12px; width:100%; box-sizing:border-box; box-shadow:0 1px 3px rgba(0,0,0,0.08);">
    <h2 style="font-size:20px; font-weight:600; margin-bottom:8px;">
        Pengaturan Website
    </h2>

    <p style="color:#6b7280; font-size:14px; margin-bottom:25px;">
        Atur informasi dan tampilan website kelas.
    </p>

    <form action="{{ route('admin.site-settings.update') }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Nama Website --}}
        <div style="margin-bottom:20px;">
            <label style="display:block; margin-bottom:8px;">Nama Website</label>

            <input type="text" name="site_name"
                value="{{ old('site_name', $siteSetting->site_name ?? '') }}"
                placeholder="Contoh: XI RPL 1"
                required
                style="width:100%; padding:11px; border:1px solid #d1d5db; border-radius:8px; box-sizing:border-box;">

            @error('site_name')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        {{-- Hero Title --}}
        <div style="margin-bottom:20px;">
            <label style="display:block; margin-bottom:8px;">Judul Halaman Utama</label>

            <input type="text" name="hero_title"
                value="{{ old('hero_title', $siteSetting->hero_title ?? '') }}"
                placeholder="Masukkan judul halaman utama"
                required
                style="width:100%; padding:11px; border:1px solid #d1d5db; border-radius:8px; box-sizing:border-box;">

            @error('hero_title')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        {{-- Hero Subtitle --}}
        <div style="margin-bottom:20px;">
            <label style="display:block; margin-bottom:8px;">Subjudul Halaman Utama</label>

            <textarea name="hero_subtitle" rows="3"
                placeholder="Masukkan subjudul halaman utama"
                style="width:100%; padding:11px; border:1px solid #d1d5db; border-radius:8px; box-sizing:border-box;">{{ old('hero_subtitle', $siteSetting->hero_subtitle ?? '') }}</textarea>

            @error('hero_subtitle')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        {{-- Hero Image --}}
        <div style="margin-bottom:25px;">
            <label style="display:block; margin-bottom:10px;">Background Halaman Utama</label>

            @if(!empty($siteSetting?->hero_image))
                <img src="{{ asset('storage/' . $siteSetting->hero_image) }}"
                    style="width:260px; height:150px; object-fit:cover; border-radius:8px; display:block; margin-bottom:12px;">
            @endif

            <input type="file" name="hero_image" accept="image/*"
                style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">

            <small style="color:#6b7280; display:block; margin-top:6px;">
                Format JPG, JPEG, PNG, WEBP. Maksimal 4 MB.
            </small>

            @error('hero_image')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        {{-- Logo --}}
        <div style="margin-bottom:25px;">
            <label style="display:block; margin-bottom:10px;">Logo Website</label>

            @if(!empty($siteSetting?->logo))
                <img src="{{ asset('storage/' . $siteSetting->logo) }}"
                    style="width:110px; height:110px; object-fit:contain; border:1px solid #e5e7eb; border-radius:8px; padding:5px; display:block; margin-bottom:12px;">
            @endif

            <input type="file" name="logo" accept="image/*"
                style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;">

            <small style="color:#6b7280; display:block; margin-top:6px;">
                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
            </small>

            @error('logo')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <hr style="border:0; border-top:1px solid #e5e7eb; margin:25px 0;">

        <h3 style="font-size:17px; font-weight:600; margin-bottom:18px;">
            Media Sosial Kelas
        </h3>

        {{-- Media Sosial --}}
        @foreach([
            'whatsapp' => 'WhatsApp',
            'github' => 'GitHub',
            'tiktok' => 'TikTok',
            'instagram' => 'Instagram',
        ] as $field => $label)

            <div style="margin-bottom:18px;">
                <label style="display:block; margin-bottom:8px;">{{ $label }}</label>

                <input type="text" name="{{ $field }}"
                    value="{{ old($field, $siteSetting?->$field ?? '') }}"
                    placeholder="Masukkan link {{ $label }}"
                    style="width:100%; padding:11px; border:1px solid #d1d5db; border-radius:8px; box-sizing:border-box;">

                @error($field)
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

        @endforeach

        {{-- Tombol Simpan --}}
        <div style="margin-top:25px;">
            <button type="submit"
                style="background:#2563eb; color:white; padding:11px 22px; border:none; border-radius:8px; font-size:14px; cursor:pointer;">
                Simpan Pengaturan
            </button>
        </div>

    </form>

</div>

@endsection