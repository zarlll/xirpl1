<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Album;
use App\Models\Photo;
use App\Models\Structure;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah anggota kelas
        $totalMembers = Member::count();

        // Menghitung jumlah album
        $totalAlbums = Album::count();

        // Menghitung jumlah foto
        $totalPhotos = Photo::count();

        // Menghitung jumlah pengurus kelas
        $totalStructures = Structure::count();

        // Mengambil 5 anggota terbaru
        $latestMembers = Member::latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'totalMembers',
            'totalAlbums',
            'totalPhotos',
            'totalStructures',
            'latestMembers'
        ));
    }
}
