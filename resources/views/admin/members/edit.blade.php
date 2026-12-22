
@extends('admin.layouts.app')

@section('header', 'Edit Data Anggota')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <form action="{{ route('admin.members.update', $member->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-2">Nomor Absen</label>
            <input type="number" name="attendance_number"
                value="{{ old('attendance_number', $member->attendance_number) }}"
                class="w-full border rounded-lg p-2">
            @error('attendance_number')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Nama Anggota</label>
            <input type="text" name="name"
                value="{{ old('name', $member->name) }}"
                class="w-full border rounded-lg p-2">
            @error('name')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Foto Saat Ini</label>

            @if ($member->photo)
               <img src="{{ asset('storage/' . $member->photo) }}"
     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; margin-bottom: 12px;">
            @else
                <p class="text-gray-500 mb-3">Belum ada foto.</p>
            @endif

            <label class="block font-semibold mb-2">Ganti Foto</label>
            <input type="file" name="photo"
                class="w-full border rounded-lg p-2">
            @error('photo')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="4"
                class="w-full border rounded-lg p-2">{{ old('description', $member->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit"
                style="background-color:#2563eb; color:white; padding:10px 18px; border-radius:8px; font-weight:bold;">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.members.index') }}"
                style="background-color:#6b7280; color:white; padding:10px 18px; border-radius:8px; font-weight:bold;">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
