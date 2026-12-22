
@extends('admin.layouts.app')

@section('header', 'Profil Kelas')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Profil Kelas</h2>
            <p class="text-sm text-gray-500">Kelola informasi profil kelas.</p>
        </div>

        @if (!$classProfile)
            <a href="{{ route('admin.class-profile.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                + Tambah Profil
            </a>
        @endif
    </div>

    @if ($classProfile)
        <div class="border rounded-xl p-5">

            <h3 class="text-lg font-bold text-gray-800 mb-4">
                {{ $classProfile->class_name }}
            </h3>

            <div class="space-y-3 text-gray-600">

                <p>
                    <strong>Nama Kelas:</strong>
                    {{ $classProfile->class_name }}
                </p>

                <p>
                    <strong>Jurusan:</strong>
                    {{ $classProfile->major }}
                </p>

                <p>
                    <strong>Wali Kelas:</strong>
                    {{ $classProfile->homeroom_teacher ?? '-' }}
                </p>

                <p>
                    <strong>Motto:</strong>
                    {{ $classProfile->motto ?? '-' }}
                </p>

                <div>
                    <strong>Deskripsi:</strong>
                    <p class="mt-1">{{ $classProfile->description ?? '-' }}</p>
                </div>

                <div>
                    <strong>Sejarah:</strong>
                    <p class="mt-1">{{ $classProfile->history ?? '-' }}</p>
                </div>

                <div>
                    <strong>Visi:</strong>
                    <p class="mt-1">{{ $classProfile->vision ?? '-' }}</p>
                </div>

                <div>
                    <strong>Misi:</strong>
                    <p class="mt-1">{{ $classProfile->mission ?? '-' }}</p>
                </div>

            </div>

            <div class="flex gap-2 mt-6 pt-5 border-t">

                <a href="{{ route('admin.class-profile.edit', $classProfile->id) }}"
    style="display: inline-block; background-color: #eab308; color: white; padding: 10px 16px; border-radius: 8px; font-weight:;">
    Edit Profil
</a>
                <form action="{{ route('admin.class-profile.destroy', $classProfile->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus profil kelas ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        Hapus Profil
                    </button>

                </form>

            </div>

        </div>
    @else
        <p class="text-gray-500">Belum ada profil kelas.</p>
    @endif

</div>
@endsection
