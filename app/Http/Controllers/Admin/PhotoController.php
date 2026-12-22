<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    // Menampilkan foto dalam album
   public function index($albumId)
{
    $album = Album::with('photos')->findOrFail($albumId);
    $photos = $album->photos;

    return view('admin.photos.index', compact('album', 'photos'));
}

    // Halaman tambah foto
    public function create($albumId)
    {
        $album = Album::findOrFail($albumId);

        return view('admin.photos.create', compact('album'));
    }

    // Menyimpan foto
    public function store(Request $request, $albumId)
    {
        $album = Album::findOrFail($albumId);

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        $image = $request->file('image')->store('photos', 'public');

        $album->photos()->create([
            'image' => $image,
            'caption' => $request->caption,
        ]);

        return redirect()->route('admin.photos.index', $album->id)
            ->with('success', 'Foto berhasil ditambahkan!');
    }

    // Halaman edit foto
    public function edit($id)
    {
        $photo = Photo::findOrFail($id);

        return view('admin.photos.edit', compact('photo'));
    }

    // Memperbarui foto
    public function update(Request $request, $id)
    {
        $photo = Photo::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($photo->image) {
                Storage::disk('public')->delete($photo->image);
            }

            $photo->image = $request->file('image')->store('photos', 'public');
        }

        $photo->caption = $request->caption;
        $photo->save();

        return redirect()->route('admin.photos.index', $photo->album_id)
            ->with('success', 'Foto berhasil diperbarui!');
    }

    // Menghapus foto
    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);
        $albumId = $photo->album_id;

        if ($photo->image) {
            Storage::disk('public')->delete($photo->image);
        }

        $photo->delete();

        return redirect()->route('admin.photos.index', $albumId)
            ->with('success', 'Foto berhasil dihapus!');
    }
}
