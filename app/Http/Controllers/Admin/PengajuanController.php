<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::with('mahasiswa.user', 'bidang')->latest()->paginate(10);
        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load('mahasiswa.user', 'mahasiswa.kampus', 'bidang', 'logbooks');
        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function updateStatus(Request $request, Pengajuan $pengajuan)
    {
        $validated = $request->validate([
            'status' => 'required|in:diajukan,diterima,ditolak,selesai',
            'catatan_admin' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $pengajuan) {
            $bidang = $pengajuan->bidang()->lockForUpdate()->first();

            $statusBaru = $validated['status'];
            $statusLama = $pengajuan->status;

            // Hanya status 'diterima' yang menempati slot kuota.
            $akanMenempatiKuota = $statusBaru === 'diterima';
            $sudahMenempatiKuota = $statusLama === 'diterima';

            // Cek kuota HANYA jika perubahan ini akan MENAMBAH occupancy
            // (dari status yang tidak menempati -> menjadi 'diterima').
            if ($bidang && $akanMenempatiKuota && !$sudahMenempatiKuota) {
                $jumlahDiterima = $bidang->pengajuans()
                    ->where('status', 'diterima')
                    ->count();

                if ($jumlahDiterima >= $bidang->kuota) {
                    throw ValidationException::withMessages([
                        'status' => 'Tidak dapat mengubah status menjadi "Diterima". Kuota untuk bidang ' . $bidang->nama_bidang . ' sudah penuh.',
                    ]);
                }
            }

            $pengajuan->update($validated);

            // Sinkronkan ulang jumlah pendaftar bidang terkait.
            if ($bidang) {
                $bidang->refreshPendaftarCount();
            }
        });

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function destroy(Pengajuan $pengajuan)
    {
        $bidang = $pengajuan->bidang;

        $pengajuan->delete();

        if ($bidang) {
            $bidang->refreshPendaftarCount();
        }

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Data pengajuan berhasil dihapus.');
    }

    public function sertifikat(Pengajuan $pengajuan)
    {
        abort_if($pengajuan->status !== 'selesai', 403, 'Sertifikat hanya tersedia untuk magang yang telah selesai.');

        $pengajuan->load('mahasiswa.user', 'mahasiswa.kampus');

        $pdf = Pdf::loadView('mahasiswa.sertifikat.pdf', compact('pengajuan'))
                   ->setPaper('a4', 'landscape');

        $namaFile = 'sertifikat-magang-' . str_replace(' ', '-', $pengajuan->mahasiswa->user->name ?? 'mahasiswa') . '.pdf';

        return $pdf->stream($namaFile);
    }
}