<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SertifikatController extends Controller
{
    public function cetak(Pengajuan $pengajuan)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || $pengajuan->mahasiswa_id !== $mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }

        abort_if($pengajuan->status !== 'selesai', 403, 'Sertifikat hanya tersedia untuk magang yang telah selesai.');

        $pengajuan->load('mahasiswa.user', 'mahasiswa.kampus');

        $pdf = Pdf::loadView('mahasiswa.sertifikat.pdf', compact('pengajuan'))
                   ->setPaper('a4', 'landscape');

        return $pdf->download('sertifikat-magang-' . str_replace(' ', '-', $pengajuan->mahasiswa->user->name) . '.pdf');
    }
}