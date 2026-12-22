
@extends('admin.layouts.app')

@section('header', 'Tambah Anggota')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Tambah Anggota</h2>
        <p class="text-sm text-gray-500">Masukkan data anggota kelas XI RPL 1.</p>
    </div>

    <form action="{{ route('admin.members.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nomor Absen
                </label>
                <input type="number" name="attendance_number"
                    value="{{ old('attendance_number') }}"
                    placeholder="Contoh: 1"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

                @error('attendance_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Anggota
                </label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama anggota"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Foto Anggota
                </label>
                <input type="file" name="photo"
                    accept="image/*"
                    class="w-full border border-gray-300 rounded-lg p-2">

                <p class="text-xs text-gray-500 mt-1">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </p>

                @error('photo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea name="description" rows="4"
                    placeholder="Masukkan deskripsi anggota..."
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="flex gap-2 mt-8">

            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                Simpan Anggota
            </button>

            <a href="{{ route('admin.members.index') }}"
                class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-300">
                Batal
            </a>

        </div>

    </form>

</div>
@endsection
