
@extends('admin.layouts.app')

@section('title', 'Tambah Profil Kelas')
@section('header', 'Tambah Profil Kelas')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-xl shadow-sm p-6">

        <h2 class="text-xl font-bold text-gray-800 mb-2">
            Tambah Profil Kelas
        </h2>

        <p class="text-gray-500 mb-6">
            Lengkapi informasi kelas XI RPL 1.
        </p>

        <form action="{{ route('admin.class-profile.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Nama Kelas -->
                <div>
                    <label class="block mb-2 font-medium">Nama Kelas</label>
                    <input type="text" name="class_name"
                        value="{{ old('class_name') }}"
                        class="w-full border-gray-300 rounded-lg"
                        placeholder="Contoh: XI RPL 1">

                    @error('class_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jurusan -->
                <div>
                    <label class="block mb-2 font-medium">Jurusan</label>
                    <input type="text" name="major"
                        value="{{ old('major') }}"
                        class="w-full border-gray-300 rounded-lg"
                        placeholder="Contoh: Rekayasa Perangkat Lunak">

                    @error('major')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Wali Kelas -->
                <div>
                    <label class="block mb-2 font-medium">Wali Kelas</label>
                    <input type="text" name="homeroom_teacher"
                        value="{{ old('homeroom_teacher') }}"
                        class="w-full border-gray-300 rounded-lg"
                        placeholder="Nama wali kelas">
                </div>

                <!-- Motto -->
                <div>
                    <label class="block mb-2 font-medium">Motto Kelas</label>
                    <input type="text" name="motto"
                        value="{{ old('motto') }}"
                        class="w-full border-gray-300 rounded-lg"
                        placeholder="Motto kelas">
                </div>

            </div>

            <!-- Deskripsi -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">Deskripsi</label>
                <textarea name="description" rows="3"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Ceritakan tentang kelas...">{{ old('description') }}</textarea>
            </div>

            <!-- Sejarah -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">Sejarah Kelas</label>
                <textarea name="history" rows="3"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Sejarah terbentuknya kelas...">{{ old('history') }}</textarea>
            </div>

            <!-- Visi -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">Visi</label>
                <textarea name="vision" rows="3"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Visi kelas...">{{ old('vision') }}</textarea>
            </div>

            <!-- Misi -->
            <div class="mt-5">
                <label class="block mb-2 font-medium">Misi</label>
                <textarea name="mission" rows="4"
                    class="w-full border-gray-300 rounded-lg"
                    placeholder="Misi kelas...">{{ old('mission') }}</textarea>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('admin.class-profile.index') }}"
                    class="px-5 py-3 rounded-lg bg-gray-200 hover:bg-gray-300">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">
                    Simpan Profil
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
