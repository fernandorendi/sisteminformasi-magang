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
        $laporans = LaporanMagang::with('mahasiswa.user', 'pengajuan.bidang')
            // Hanya laporan mahasiswa yang pembimbingnya adalah akun ini
            ->whereHas('pengajuan', fn ($q) => $q->where('pembimbing_id', Auth::id()))
            ->latest()
            ->paginate(10);

        return view('pembimbing.laporan-magang.index', compact('laporans'));
    }

    public function show(LaporanMagang $laporan)
    {
        $this->authorizePembimbing($laporan);

        $laporan->load('mahasiswa.user', 'mahasiswa.kampus', 'pengajuan.bidang');

        return view('pembimbing.laporan-magang.show', compact('laporan'));
    }

    public function updateStatus(Request $request, LaporanMagang $laporan)
    {
        $this->authorizePembimbing($laporan);

        $validated = $request->validate([
            'status' => 'required|in:diajukan,disetujui,revisi',
            'catatan_admin' => 'nullable|string',
        ]);

        $laporan->update($validated);

        return redirect()->route('pembimbing.laporan-magang.show', $laporan)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    /** Pembimbing hanya boleh membuka laporan mahasiswa yang ditetapkan padanya. */
    private function authorizePembimbing(LaporanMagang $laporan): void
    {
        $laporan->loadMissing('pengajuan');

        abort_unless(
            $laporan->pengajuan && (int) $laporan->pengajuan->pembimbing_id === (int) Auth::id(),
            403,
            'Laporan ini bukan dari mahasiswa yang Anda bimbing.'
        );
    }
}