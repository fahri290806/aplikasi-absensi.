<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    // Menampilkan halaman utama dan data absensi
    public function index()
    {
        $attendances = Attendance::latest()->get();
        return view('absensi.index', compact('attendances'));
    }

    // Menyimpan data absensi baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'keterangan' => 'required|in:Hadir,Izin,Sakit',
        ]);

        Attendance::create($request->all());

        return redirect()->back()->with('success', 'Data absensi berhasil disimpan!');
    }
}