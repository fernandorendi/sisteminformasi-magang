<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanMagang;
use Illuminate\Http\Request;

class LaporanMagangController extends Controller
{
    public function index()
    {
        $laporans = LaporanMagang::with('mahasiswa.user', 'pengajuan.bidang')->latest()->paginate(10);

        return view('admin.laporan-magang.index', compact('laporans'));
    }

    public function show(LaporanMagang $laporan)
    {
        $laporan->load('mahasiswa.user', 'mahasiswa.kampus', 'pengajuan.bidang');

        return view('admin.laporan-magang.show', compact('laporan'));
    }

    public function updateStatus(Request $request, LaporanMagang $laporan)
    {
        $validated = $request->validate([
            'status' => 'required|in:diajukan,disetujui,revisi',
            'catatan_admin' => 'nullable|string',
        ]);

        $laporan->update($validated);

        return redirect()->route('admin.laporan-magang.show', $laporan)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}