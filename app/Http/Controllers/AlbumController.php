<?php

namespace App\Http\Controllers;

use App\Models\Album;

class AlbumController extends Controller
{
    public function index()
    {
        // Mengambil semua album beserta foto
        $albums = Album::with('photos')
            ->latest()
            ->get();

        return view('album', compact('albums'));
    }

    public function show($id)
    {
        // Mengambil album berdasarkan ID beserta foto
        $album = Album::with('photos')->findOrFail($id);

        return view('album-detail', compact('album'));
    }
}
