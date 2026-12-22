<?php

namespace App\Http\Controllers;

use App\Models\ClassProfile;
use App\Models\SiteSetting;
use App\Models\Album;
use App\Models\Member;
use App\Models\Structure;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil informasi kelas
        $classProfile = ClassProfile::first();

        // Mengambil pengaturan website
        $siteSetting = SiteSetting::first();

        // Mengambil 3 album terbaru
        $albums = Album::with('photos')
            ->latest()
            ->take(3)
            ->get();

        // Menghitung jumlah anggota kelas
        $totalMembers = Member::count();

        // Mengambil struktur organisasi
        $structures = Structure::with('member')
            ->orderBy('sort_order')
            ->get();

        return view('home', compact(
            'classProfile',
            'siteSetting',
            'albums',
            'totalMembers',
            'structures'
        ));
    }
}
