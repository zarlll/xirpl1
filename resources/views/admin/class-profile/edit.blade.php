
@extends('admin.layouts.app')

@section('header', 'Edit Profil Kelas')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Edit Profil Kelas</h2>
        <p class="text-sm text-gray-500">Ubah informasi profil kelas.</p>
    </div>

    <form action="{{ route('admin.class-profile.update', $classProfile->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kelas
                </label>
                <input type="text" name="class_name"
                    value="{{ old('class_name', $classProfile->class_name) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @error('class_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jurusan
                </label>
                <input type="text" name="major"
                    value="{{ old('major', $classProfile->major) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @error('major')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Wali Kelas
                </label>
                <input type="text" name="homeroom_teacher"
                    value="{{ old('homeroom_teacher', $classProfile->homeroom_teacher) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Motto
                </label>
                <input type="text" name="motto"
                    value="{{ old('motto', $classProfile->motto) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea name="description" rows="3"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description', $classProfile->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Sejarah
                </label>
                <textarea name="history" rows="3"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('history', $classProfile->history) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Visi
                </label>
                <textarea name="vision" rows="3"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('vision', $classProfile->vision) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Misi
                </label>
                <textarea name="mission" rows="3"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('mission', $classProfile->mission) }}</textarea>
            </div>

        </div>

        <div class="flex gap-2 mt-8">
            <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.class-profile.index') }}"
                class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-300">
                Batal
            </a>
        </div>

    </form>

</div>
@endsection
