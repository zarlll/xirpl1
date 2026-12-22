<?php

namespace App\Http\Controllers;

use App\Models\Structure;

class StructureController extends Controller
{
    public function index()
    {
        // Mengambil struktur beserta data anggota
        $structures = Structure::with('member')
            ->orderBy('sort_order')
            ->get();

        return view('structure', compact('structures'));
    }
}
