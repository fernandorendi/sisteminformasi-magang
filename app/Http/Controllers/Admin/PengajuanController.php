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
        $pengajuans = Pengajuan::with('mahasiswa.user', 'bidang', 'kelompok.pengajuans')->latest()->paginate(10);
        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load(
            'mahasiswa.user', 'mahasiswa.kampus', 'bidang', 'logbooks',
            'kelompok.pengajuans.mahasiswa.user', 'kelompok.pengajuans.mahasiswa.kampus'
        );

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

            // Satu keputusan berlaku untuk seluruh anggota kelompok
            $semua = $pengajuan->kelompok_id
                ? Pengajuan::where('kelompok_id', $pengajuan->kelompok_id)->lockForUpdate()->get()
                : collect([$pengajuan]);

            $statusBaru = $validated['status'];

            // Hanya status 'diterima' yang menempati slot kuota.
            // Cek kuota hanya untuk orang yang BARU akan menempati slot.
            if ($bidang && $statusBaru === 'diterima') {
                $akanMenempati = $semua->where('status', '!=', 'diterima')->count();

                $jumlahDiterima = $bidang->pengajuans()
                    ->where('status', 'diterima')
                    ->count();

                if ($akanMenempati > 0 && $jumlahDiterima + $akanMenempati > $bidang->kuota) {
                    $sisa = max($bidang->kuota - $jumlahDiterima, 0);
                    throw ValidationException::withMessages([
                        'status' => 'Tidak dapat mengubah status menjadi "Diterima". Kuota bidang ' . $bidang->nama_bidang
                            . ' tersisa ' . $sisa . ' tempat, sedangkan yang akan diterima ' . $akanMenempati . ' orang.',
                    ]);
                }
            }

            Pengajuan::whereIn('id', $semua->pluck('id'))->update($validated);

            // Sinkronkan ulang jumlah pendaftar bidang terkait.
            if ($bidang) {
                $bidang->refreshPendaftarCount();
            }
        });

        $jumlah = $pengajuan->kelompok_id
            ? Pengajuan::where('kelompok_id', $pengajuan->kelompok_id)->count()
            : 1;

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('success', $jumlah > 1
                ? "Status pengajuan berhasil diperbarui untuk {$jumlah} anggota kelompok."
                : 'Status pengajuan berhasil diperbarui.');
    }

    /** Admin memberi / mengubah nama kelompok (mahasiswa tidak bisa mengisi). */
    public function updateNamaKelompok(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->isKelompok(), 404, 'Pengajuan ini bukan pengajuan kelompok.');

        $validated = $request->validate([
            'nama_kelompok' => 'required|string|max:100',
        ], [
            'nama_kelompok.required' => 'Nama kelompok wajib diisi.',
            'nama_kelompok.max' => 'Nama kelompok maksimal 100 karakter.',
        ]);

        $pengajuan->kelompok->update([
            'nama_kelompok' => $validated['nama_kelompok'],
        ]);

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('success', 'Nama kelompok berhasil disimpan.');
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