<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    // Menampilkan semua anggota
    public function index()
    {
        $members = Member::orderBy('attendance_number')->get();

        return view('admin.members.index', compact('members'));
    }

    // Menampilkan halaman tambah anggota
    public function create()
    {
        return view('admin.members.create');
    }

    // Menyimpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'attendance_number' => 'required|integer|unique:members,attendance_number',
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->only([
            'attendance_number',
            'name',
            'description',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('members', 'public');
        }

        Member::create($data);

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    // Menampilkan halaman edit anggota
    public function edit($id)
    {
        $member = Member::findOrFail($id);

        return view('admin.members.edit', compact('member'));
    }

    // Memperbarui data anggota
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'attendance_number' => 'required|integer|unique:members,attendance_number,' . $id,
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->only([
            'attendance_number',
            'name',
            'description',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }

            $data['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($data);

        return redirect()->route('admin.members.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    // Menghapus anggota
    public function destroy($id)
    {
        $member = Member::findOrFail($id);

        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }

        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota berhasil dihapus!');
    }
}
