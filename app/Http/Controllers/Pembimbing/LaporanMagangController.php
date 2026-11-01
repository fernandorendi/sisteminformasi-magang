<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\LaporanMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanMagangController extends Controller
{
    public function index()
    {
        $bidangId = $this->bidangId();

        $laporans = LaporanMagang::with('mahasiswa.user', 'pengajuan.bidang')
            ->whereHas('pengajuan', fn ($q) => $q->where('bidang_id', $bidangId))
            ->latest()
            ->paginate(10);

        return view('pembimbing.laporan-magang.index', compact('laporans'));
    }

    public function show(LaporanMagang $laporan)
    {
        $this->authorizeBidang($laporan);

        $laporan->load('mahasiswa.user', 'mahasiswa.kampus', 'pengajuan.bidang');

        return view('pembimbing.laporan-magang.show', compact('laporan'));
    }

    public function updateStatus(Request $request, LaporanMagang $laporan)
    {
        $this->authorizeBidang($laporan);

        $validated = $request->validate([
            'status' => 'required|in:diajukan,disetujui,revisi',
            'catatan_admin' => 'nullable|string',
        ]);

        $laporan->update($validated);

        return redirect()->route('pembimbing.laporan-magang.show', $laporan)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    private function bidangId(): int
    {
        $id = Auth::user()->bidang_id;

        abort_if(!$id, 403, 'Akun pembimbing belum ditempatkan pada bidang. Hubungi Super Admin.');

        return (int) $id;
    }

    /** Pembimbing hanya boleh membuka laporan dari bidangnya sendiri. */
    private function authorizeBidang(LaporanMagang $laporan): void
    {
        $laporan->loadMissing('pengajuan');

        abort_unless(
            $laporan->pengajuan && (int) $laporan->pengajuan->bidang_id === $this->bidangId(),
            403,
            'Laporan ini bukan dari bidang yang Anda bimbing.'
        );
    }
}