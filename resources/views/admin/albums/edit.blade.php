
@extends('admin.layouts.app')

@section('header', 'Edit Album')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <h2 class="text-lg font-bold mb-5">Edit Album Kegiatan</h2>

    <form action="{{ route('admin.albums.update', $album->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-2">Judul Album</label>

            <input type="text" name="title"
                value="{{ old('title', $album->title) }}"
                class="w-full border rounded-lg p-2">

            @error('title')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Deskripsi</label>

            <textarea name="description" rows="4"
                class="w-full border rounded-lg p-2">{{ old('description', $album->description) }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-2">Tanggal Kegiatan</label>

            <input type="date" name="event_date"
                value="{{ old('event_date', $album->event_date ? \Carbon\Carbon::parse($album->event_date)->format('Y-m-d') : '') }}"
                class="w-full border rounded-lg p-2">

            @error('event_date')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit"
                style="background: #2563eb; color: white; padding: 10px 18px; border-radius: 8px; font-weight: bold;">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.albums.index') }}"
                style="background: #6b7280; color: white; padding: 10px 18px; border-radius: 8px; font-weight: bold;">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
