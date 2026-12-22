
@extends('admin.layouts.app')

@section('header', 'Data Anggota')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Data Anggota Kelas</h2>
            <p class="text-sm text-gray-500">Kelola seluruh data anggota XI RPL 1.</p>
        </div>

        <a href="{{ route('admin.members.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Tambah Anggota
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-600">

            <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3">No. Absen</th>
                    <th class="px-4 py-3">Nama Anggota</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($members as $member)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="px-4 py-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3">
                            @if ($member->photo)
                              <img
    src="{{ asset('storage/' . $member->photo) }}"
    onclick="showImage(this.src)"
    style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; cursor: pointer;"
>
                            @else
                                <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500 text-xs">No Foto</span>
                                </div>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            {{ $member->attendance_number }}
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $member->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $member->description ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex justify-center gap-2">

                               <div style="display: flex; align-items: center; gap: 8px;">

    <button type="button"
        onclick="window.location.href='{{ route('admin.members.edit', $member->id) }}'"
        style="width: 65px; height: 34px; background: #eab308; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: ;">
        Edit
    </button>

    <form action="{{ route('admin.members.destroy', $member->id) }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin menghapus anggota ini?')"
        style="margin: 0;">

        @csrf
        @method('DELETE')

        <button type="submit"
            style="width: 65px; height: 34px; background: #dc2626; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: ;">
            Hapus
        </button>
    </form>

</div>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-500">
                            Belum ada data anggota.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-4 text-sm text-gray-500">
        Total Anggota: {{ $members->count() }}
    </div>

</div>
@endsection

<!-- Modal Preview Foto -->
<div id="imageModal"
    onclick="this.style.display='none'"
    style="display:none; position:fixed; z-index:9999; 
    left:0; top:0; width:100%; height:100%; 
    background:rgba(0,0,0,0.8); 
    justify-content:center; align-items:center;">

    <img id="previewImage"
        style="max-width:80%; max-height:80%; 
        object-fit:contain; border-radius:10px;">
</div>

<script>
    function showImage(src) {
        document.getElementById('previewImage').src = src;
        document.getElementById('imageModal').style.display = 'flex';
    }
</script>