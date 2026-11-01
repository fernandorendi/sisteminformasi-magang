<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\LaporanMagang;
use App\Models\Logbook;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $bidang = Auth::user()->bidang;

        // Pembimbing belum ditempatkan pada bidang mana pun
        if (!$bidang) {
            return view('pembimbing.dashboard', [
                'bidang' => null,
                'totalMahasiswa' => 0,
                'totalLogbook' => 0,
                'laporanMenunggu' => 0,
                'laporanDisetujui' => 0,
            ]);
        }

        $milikBidang = fn ($q) => $q->where('bidang_id', $bidang->id);

        $totalMahasiswa = Pengajuan::where('bidang_id', $bidang->id)
            ->whereIn('status', ['diterima', 'selesai'])
            ->distinct()
            ->count('mahasiswa_id');

        $totalLogbook = Logbook::whereHas('pengajuan', $milikBidang)->count();

        $laporanMenunggu = LaporanMagang::whereHas('pengajuan', $milikBidang)
            ->where('status', 'diajukan')->count();

        $laporanDisetujui = LaporanMagang::whereHas('pengajuan', $milikBidang)
            ->where('status', 'disetujui')->count();

        return view('pembimbing.dashboard', compact(
            'bidang', 'totalMahasiswa', 'totalLogbook', 'laporanMenunggu', 'laporanDisetujui'
        ));
    }
}