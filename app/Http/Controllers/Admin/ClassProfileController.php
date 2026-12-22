<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassProfile;
use Illuminate\Http\Request;

class ClassProfileController extends Controller
{
    // Menampilkan profil kelas
    public function index()
    {
        $classProfile = ClassProfile::first();

        return view('admin.class-profile.index', compact('classProfile'));
    }

    // Menampilkan form tambah profil
    public function create()
    {
        return view('admin.class-profile.create');
    }

    // Menyimpan profil kelas
    public function store(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string|max:100',
            'major' => 'required|string|max:100',
            'description' => 'nullable|string',
            'history' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'motto' => 'nullable|string|max:255',
            'homeroom_teacher' => 'nullable|string|max:255',
        ]);

        ClassProfile::create($request->all());

        return redirect()
            ->route('admin.class-profile.index')
            ->with('success', 'Profil kelas berhasil ditambahkan!');
    }

    // Menampilkan form edit profil
    public function edit($id)
    {
        $classProfile = ClassProfile::findOrFail($id);

        return view('admin.class-profile.edit', compact('classProfile'));
    }

    // Memperbarui profil kelas
    public function update(Request $request, $id)
    {
        $request->validate([
            'class_name' => 'required|string|max:100',
            'major' => 'required|string|max:100',
            'description' => 'nullable|string',
            'history' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'motto' => 'nullable|string|max:255',
            'homeroom_teacher' => 'nullable|string|max:255',
        ]);

        $classProfile = ClassProfile::findOrFail($id);

        $classProfile->update($request->all());

        return redirect()
            ->route('admin.class-profile.index')
            ->with('success', 'Profil kelas berhasil diperbarui!');
    }
    public function destroy($id)
{
    $classProfile = ClassProfile::findOrFail($id);

    $classProfile->delete();

    return redirect()
        ->route('admin.class-profile.index')
        ->with('success', 'Profil kelas berhasil dihapus!');
}
}
