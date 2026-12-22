<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Structure;
use App\Models\Member;
use Illuminate\Http\Request;

class StructureController extends Controller
{
    // Menampilkan struktur kelas
    public function index()
    {
        $structures = Structure::with('member')
            ->orderBy('sort_order')
            ->get();

        return view('admin.structures.index', compact('structures'));
    }

    // Halaman tambah struktur
    public function create()
    {
        $members = Member::orderBy('attendance_number')->get();

        return view('admin.structures.create', compact('members'));
    }

    // Menyimpan struktur
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'position' => 'required|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'required|integer|min:1',
        ]);

        Structure::create($request->all());

        return redirect()->route('admin.structures.index')
            ->with('success', 'Struktur kelas berhasil ditambahkan!');
    }

    // Halaman edit struktur
    public function edit($id)
    {
        $structure = Structure::findOrFail($id);
        $members = Member::orderBy('attendance_number')->get();

        return view('admin.structures.edit', compact('structure', 'members'));
    }

    // Memperbarui struktur
    public function update(Request $request, $id)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'position' => 'required|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'required|integer|min:1',
        ]);

        $structure = Structure::findOrFail($id);
        $structure->update($request->all());

        return redirect()->route('admin.structures.index')
            ->with('success', 'Struktur kelas berhasil diperbarui!');
    }

    // Menghapus struktur
    public function destroy($id)
    {
        $structure = Structure::findOrFail($id);
        $structure->delete();

        return redirect()->route('admin.structures.index')
            ->with('success', 'Struktur kelas berhasil dihapus!');
    }
}
