
@extends('admin.layouts.app')

@section('header', 'Struktur Organisasi')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-lg font-bold">Data Struktur Organisasi</h2>

        <a href="{{ route('admin.structures.create') }}"
            style="background: #2563eb; color: white; padding: 8px 16px; border-radius: 8px; font-weight: ;">
            + Tambah Jabatan
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-3 border">No</th>
                    <th class="p-3 border">Nama Anggota</th>
                    <th class="p-3 border">Jabatan</th>
                    <th class="p-3 border">Deskripsi</th>
                    <th class="p-3 border">Urutan</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($structures as $structure)
                    <tr>
                        <td class="p-3 border">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-3 border">
                            {{ $structure->member->name ?? '-' }}
                        </td>

                        <td class="p-3 border">
                            {{ $structure->position }}
                        </td>

                        <td class="p-3 border">
                            {{ $structure->description ?? '-' }}
                        </td>

                        <td class="p-3 border">
                            {{ $structure->sort_order }}
                        </td>

                        <td class="p-3 border">
                            <div style="display: flex; align-items: center; gap: 8px;">

                                <button type="button"
                                    onclick="window.location.href='{{ route('admin.structures.edit', $structure->id) }}'"
                                    style="width: 65px; height: 34px; background: #eab308; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: ;">
                                    Edit
                                </button>

                                <form action="{{ route('admin.structures.destroy', $structure->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')"
                                    style="margin: 0;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        style="width: 65px; height: 34px; background: #dc2626; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: ;">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            Belum ada data struktur organisasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
