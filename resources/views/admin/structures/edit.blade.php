
@extends('admin.layouts.app')

@section('header', 'Edit Jabatan')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <h2 class="text-lg font-bold mb-5">Edit Struktur Organisasi</h2>

    <form action="{{ route('admin.structures.update', $structure->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-2">Nama Anggota</label>

            <select name="member_id" class="w-full border rounded-lg p-2">
                <option value="">-- Pilih Anggota --</option>

                @foreach ($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id', $structure->member_id) == $member->id ? 'selected' : '' }}>
                        {{ $member->attendance_number }} - {{ $member->name }}
                    </option>
                @endforeach
            </select>

            @error('member_id')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Jabatan</label>

            <input type="text" name="position"
                value="{{ old('position', $structure->position) }}"
                placeholder="Contoh: Ketua Kelas"
                class="w-full border rounded-lg p-2">

            @error('position')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Deskripsi</label>

            <textarea name="description" rows="4"
                class="w-full border rounded-lg p-2">{{ old('description', $structure->description) }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-2">Urutan Tampilan</label>

            <input type="number" name="sort_order"
                value="{{ old('sort_order', $structure->sort_order) }}"
                class="w-full border rounded-lg p-2">

            @error('sort_order')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit"
                style="background: #2563eb; color: white; padding: 10px 18px; border-radius: 8px; font-weight: ;">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.structures.index') }}"
                style="background: #6b7280; color: white; padding: 10px 18px; border-radius: 8px; font-weight: ;">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
