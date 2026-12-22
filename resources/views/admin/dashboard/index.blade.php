
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('header', 'Dashboard')

@section('content')

    <!-- Sambutan -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">
            Selamat Datang, Admin!
        </h2>
        <p class="text-gray-500 mt-1">
            Berikut ringkasan data website kelas XI RPL 1.
        </p>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- Total Anggota -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Anggota</p>
            <h3 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $totalMembers }}
            </h3>
            <p class="text-sm text-gray-400 mt-2">Anggota kelas</p>
        </div>

        <!-- Total Album -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Album</p>
            <h3 class="text-3xl font-bold text-purple-600 mt-2">
                {{ $totalAlbums }}
            </h3>
            <p class="text-sm text-gray-400 mt-2">Album kegiatan</p>
        </div>

        <!-- Total Foto -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Foto</p>
            <h3 class="text-3xl font-bold text-green-600 mt-2">
                {{ $totalPhotos }}
            </h3>
            <p class="text-sm text-gray-400 mt-2">Dokumentasi kelas</p>
        </div>

        <!-- Total Struktur -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Pengurus</p>
            <h3 class="text-3xl font-bold text-orange-600 mt-2">
                {{ $totalStructures }}
            </h3>
            <p class="text-sm text-gray-400 mt-2">Jabatan kelas</p>
        </div>

    </div>

    <!-- Anggota Terbaru -->
    <div class="bg-white rounded-xl shadow-sm mt-8">

        <div class="p-6 border-b">
            <h3 class="text-lg font-bold text-gray-800">
                Anggota Terbaru
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Lima anggota terakhir yang ditambahkan.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-50 text-gray-500 text-sm">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Anggota</th>
                        <th class="px-6 py-4">Nomor Absen</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse ($latestMembers as $member)
                        <tr>
                            <td class="px-6 py-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $member->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $member->attendance_number }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data anggota.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
