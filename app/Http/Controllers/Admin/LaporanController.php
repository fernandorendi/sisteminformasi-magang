<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PengajuanExport;
use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Kampus;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function filteredQuery(Request $request)
    {
        $query = Pengajuan::with('mahasiswa.user', 'mahasiswa.kampus', 'bidang');

        // Fitur Search: satu kata kunci dicari di beberapa kolom sekaligus
        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_perusahaan', 'like', '%' . $keyword . '%')
                    ->orWhereHas('mahasiswa.user', function ($sub) use ($keyword) {
                        $sub->where('name', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('mahasiswa', function ($sub) use ($keyword) {
                        $sub->where('nim', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('mahasiswa.kampus', function ($sub) use ($keyword) {
                        $sub->where('nama_kampus', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('bidang', function ($sub) use ($keyword) {
                        $sub->where('nama_bidang', 'like', '%' . $keyword . '%');
                    });
            });
        }

        // Filter: Bidang Magang
        if ($request->filled('bidang_id')) {
            $query->where('bidang_id', $request->bidang_id);
        }

        // Filter: Bulan & Tahun
        if ($request->filled('bulan')) {
            $tahun = $request->filled('tahun') ? (int) $request->tahun : now()->year;
            $bulan = (int) $request->bulan;

            $awalBulan = \Carbon\Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $akhirBulan = \Carbon\Carbon::create($tahun, $bulan, 1)->endOfMonth();

            $query->where('tanggal_mulai', '<=', $akhirBulan)
                  ->where('tanggal_selesai', '>=', $awalBulan);
        } elseif ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        // Filter: Kampus
        if ($request->filled('kampus_id')) {
            $kampusId = $request->kampus_id;
            $query->whereHas('mahasiswa', function ($q) use ($kampusId) {
                $q->where('kampus_id', $kampusId);
            });
        }

        // Filter: Status (multi-pilih via checkbox)
        if ($request->filled('status') && is_array($request->status)) {
            $query->whereIn('status', $request->status);
        }

        return $query->latest();
    }

    public function index(Request $request)
    {
        $pengajuans = $this->filteredQuery($request)->get();
        $kampus = Kampus::orderBy('nama_kampus')->get();
        $bidang = Bidang::orderBy('nama_bidang')->get();

        return view('admin.laporan.index', compact('pengajuans', 'kampus', 'bidang'));
    }

    public function exportPdf(Request $request)
    {
        $pengajuans = $this->filteredQuery($request)->get();
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('pengajuans'));
        return $pdf->download('laporan-magang-' . now()->format('Ymd_His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $pengajuans = $this->filteredQuery($request)->get();
        return Excel::download(new PengajuanExport($pengajuans), 'laporan-magang-' . now()->format('Ymd_His') . '.xlsx');
    }
}