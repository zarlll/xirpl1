@extends('admin.layouts.app')

@section('header', 'Foto Album')

@section('content')

<div style="background:white; padding:25px; border-radius:12px;">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h2 style="font-size:20px; font-weight:bold;">
                {{ $album->title }}
            </h2>
            <p style="color:#6b7280; font-size:14px; margin-top:5px;">
                Daftar foto album
            </p>
        </div>

        <a href="{{ route('admin.photos.create', $album->id) }}"
            style="background:#2563eb; color:white; padding:9px 15px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:bold;">
            + Tambah Foto
        </a>

    </div>

    {{-- Card Foto --}}
    @if($album->photos->count() > 0)

        <div style="display:grid; grid-template-columns:repeat(auto-fill, 180px); gap:18px;">

            @foreach($album->photos as $photo)

                <div style="width:180px; border:1px solid #e5e7eb; border-radius:10px; overflow:hidden; background:white;">

                    {{-- Gambar Persegi --}}
                    <div style="width:180px; height:180px; background:#f3f4f6; display:flex; justify-content:center; align-items:center;">

                        <img
                            src="{{ asset('storage/' . $photo->image) }}"
                            alt="{{ $photo->caption ?? 'Foto album' }}"
                            style="width:100%; height:100%; object-fit:contain;"
                        >

                    </div>

                    {{-- Keterangan --}}
                    <div style="padding:12px;">

                        <p style="font-size:13px; font-weight:600; color:#374151; margin-bottom:12px; overflow-wrap:anywhere;">
                            {{ $photo->caption ?: 'Tidak ada keterangan' }}
                        </p>

                        {{-- Tombol --}}
                        <div style="display:flex; gap:6px;">

                            <a href="{{ route('admin.photos.edit', $photo->id) }}"
                                style="flex:1; text-align:center; background:#eab308; color:white; padding:7px 0; border-radius:6px; text-decoration:none; font-size:12px; font-weight:bold;">
                                Edit
                            </a>

                            <form action="{{ route('admin.photos.destroy', $photo->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                style="flex:1; margin:0;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="width:100%; background:#dc2626; color:white; padding:7px 0; border:none; border-radius:6px; font-size:12px; font-weight:bold; cursor:pointer;">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div style="text-align:center; padding:40px; color:#6b7280;">
            Belum ada foto di album ini.
        </div>

    @endif

</div>

@endsection