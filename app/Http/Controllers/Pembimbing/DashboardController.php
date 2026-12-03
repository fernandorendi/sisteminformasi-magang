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
                'logbookMenunggu' => 0,
                'laporanMenunggu' => 0,
                'laporanDisetujui' => 0,
            ]);
        }

        // Hanya mahasiswa yang ditetapkan admin kepada pembimbing ini
        $milikSaya = fn ($q) => $q->where('pembimbing_id', Auth::id());

        // Hanya mahasiswa yang sudah disetujui pembimbing
        $totalMahasiswa = Pengajuan::where('pembimbing_id', Auth::id())
            ->where('persetujuan_pembimbing', 'disetujui')
            ->whereIn('status', ['diterima', 'selesai'])
            ->distinct()
            ->count('mahasiswa_id');

        $totalLogbook = Logbook::whereHas('pengajuan', $milikSaya)->count();

        $logbookMenunggu = Logbook::whereHas('pengajuan', $milikSaya)
            ->where('status', Logbook::STATUS_MENUNGGU)->count();

        $laporanMenunggu = LaporanMagang::whereHas('pengajuan', $milikSaya)
            ->where('status', 'diajukan')->count();

        $laporanDisetujui = LaporanMagang::whereHas('pengajuan', $milikSaya)
            ->where('status', 'disetujui')->count();

        return view('pembimbing.dashboard', compact(
            'bidang', 'totalMahasiswa', 'totalLogbook', 'logbookMenunggu', 'laporanMenunggu', 'laporanDisetujui'
        ));
    }
}