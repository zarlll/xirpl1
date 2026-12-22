<?php

namespace App\Http\Controllers;

use App\Models\ClassProfile;

class AboutController extends Controller
{
    public function index()
    {
        // Mengambil informasi profil kelas
        $classProfile = ClassProfile::first();

        return view('about', compact('classProfile'));
    }
}
