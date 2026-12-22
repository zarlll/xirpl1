<?php

namespace App\Http\Controllers;

use App\Models\Member;

class MemberController extends Controller
{
    public function index()
    {
        // Mengambil seluruh anggota kelas
        $members = Member::orderBy('attendance_number')
            ->get();

        return view('member', compact('members'));
    }

    public function show($id)
    {
        // Mengambil detail anggota berdasarkan ID
        $member = Member::findOrFail($id);

        return view('member-detail', compact('member'));
    }
}
