<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    // Menampilkan semua album
    public function index()
    {
        $albums = Album::withCount('photos')
            ->latest()
            ->get();

        return view('admin.albums.index', compact('albums'));
    }

    // Halaman tambah album
    public function create()
    {
        return view('admin.albums.create');
    }

    // Menyimpan album
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'nullable|date',
        ]);

        Album::create($request->only([
            'title',
            'description',
            'event_date',
        ]));

        return redirect()->route('admin.albums.index')
            ->with('success', 'Album berhasil ditambahkan!');
    }

    // Halaman edit album
    public function edit($id)
    {
        $album = Album::findOrFail($id);

        return view('admin.albums.edit', compact('album'));
    }

    // Memperbarui album
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'nullable|date',
        ]);

        $album = Album::findOrFail($id);

        $album->update($request->only([
            'title',
            'description',
            'event_date',
        ]));

        return redirect()->route('admin.albums.index')
            ->with('success', 'Album berhasil diperbarui!');
    }

    // Menghapus album
    public function destroy($id)
    {
        $album = Album::findOrFail($id);

        // Hapus foto-foto dalam album
        foreach ($album->photos as $photo) {
            if ($photo->image) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($photo->image);
            }
        }

        $album->delete();

        return redirect()->route('admin.albums.index')
            ->with('success', 'Album berhasil dihapus!');
    }
}
