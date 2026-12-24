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
        // Mengambil profil kelas
        $classProfile = ClassProfile::first();

        // Mengambil pengaturan website
        $siteSetting = SiteSetting::first();

        // Mengambil semua album beserta foto
        $albums = Album::with('photos')
            ->latest()
            ->get();

        // Mengambil semua anggota kelas
        $members = Member::orderBy('attendance_number')->get();

        // Mengambil jumlah anggota
        $totalMembers = $members->count();

        // Mengambil struktur kelas beserta data anggota
        $structures = Structure::with('member')
            ->orderBy('sort_order')
            ->get();

        return view('home', compact(
            'classProfile',
            'siteSetting',
            'albums',
            'members',
            'totalMembers',
            'structures'
        ));
    }
}
