```blade
@extends('admin.layouts.app')

@section('header', 'Edit Foto')

@section('content')

<div style="background:white; padding:25px; border-radius:12px; max-width:700px;">

    <h2 style="font-size:20px; font-weight:bold; margin-bottom:8px;">
        Edit Foto
    </h2>

    <p style="color:#6b7280; margin-bottom:25px;">
        Album: {{ $photo->album->title ?? '-' }}
    </p>

    <form action="{{ route('admin.photos.update', $photo->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Foto Saat Ini --}}
        <div style="margin-bottom:20px;">

            <label style="display:block; font-weight:bold; margin-bottom:10px;">
                Foto Saat Ini
            </label>

            <img
                src="{{ asset('storage/' . $photo->image) }}"
                alt="Foto Album"
                style="width:150px; height:120px; object-fit:cover; border-radius:8px; display:block; margin-bottom:15px;"
            >

            <label style="display:block; font-weight:bold; margin-bottom:8px;">
                Ganti Foto
            </label>

            <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
                style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px;"
            >

            <small style="color:#6b7280; display:block; margin-top:6px;">
                Kosongkan jika tidak ingin mengganti foto. Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
            </small>

            @error('image')
                <small style="color:#dc2626; display:block; margin-top:5px;">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Keterangan Foto --}}
        <div style="margin-bottom:25px;">

            <label style="display:block; font-weight:bold; margin-bottom:8px;">
                Keterangan Foto
            </label>

            <input
                type="text"
                name="caption"
                value="{{ old('caption', $photo->caption) }}"
                placeholder="Masukkan keterangan foto (opsional)"
                style="width:100%; padding:11px; border:1px solid #d1d5db; border-radius:8px; box-sizing:border-box;"
            >

            @error('caption')
                <small style="color:#dc2626; display:block; margin-top:5px;">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Tombol --}}
        <div style="display:flex; gap:10px; align-items:center;">

            <button
                type="submit"
                style="background:#2563eb; color:white; padding:10px 20px; border:none; border-radius:8px; font-size:14px; font-weight:bold; cursor:pointer;"
            >
                Simpan Perubahan
            </button>

            <a
                href="{{ route('admin.photos.index', $photo->album_id) }}"
                style="background:#6b7280; color:white; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:bold; text-decoration:none;"
            >
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
```