
@extends('admin.layouts.app')

@section('header', 'Data Album')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-lg font-bold">Daftar Album</h2>

        <a href="{{ route('admin.albums.create') }}"
            style="background: #2563eb; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold;">
            + Tambah Album
        </a>
    </div>

  

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-3 border">No</th>
                    <th class="p-3 border">Judul Album</th>
                    <th class="p-3 border">Deskripsi</th>
                    <th class="p-3 border">Tanggal Kegiatan</th>
                    <th class="p-3 border">Jumlah Foto</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($albums as $album)
                    <tr>
                        <td class="p-3 border">{{ $loop->iteration }}</td>

                        <td class="p-3 border font-semibold">
                            {{ $album->title }}
                        </td>

                        <td class="p-3 border">
                            {{ $album->description ?? '-' }}
                        </td>

                        <td class="p-3 border">
                            {{ $album->event_date ?? '-' }}
                        </td>

                        <td class="p-3 border">
                            {{ $album->photos->count() }} Foto
                        </td>

                        <td class="p-3 border">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">

                                <a href="{{ route('admin.photos.index', $album->id) }}"
                                    style="background: #2563eb; color: white; padding: 6px 10px; border-radius: 8px; font-size: 14px; font-weight: bold; text-decoration: none;">
                                    Foto
                                </a>

                                <button type="button"
                                    onclick="window.location.href='{{ route('admin.albums.edit', $album->id) }}'"
                                    style="width: 65px; height: 34px; background: #eab308; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: bold;">
                                    Edit
                                </button>

                                <form action="{{ route('admin.albums.destroy', $album->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus album ini?')"
                                    style="margin: 0;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        style="width: 65px; height: 34px; background: #dc2626; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: bold;">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            Belum ada album.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
