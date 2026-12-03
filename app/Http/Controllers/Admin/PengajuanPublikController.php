<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPublik;
use App\Services\SinkronPengajuanPublik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PengajuanPublikController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanPublik::with('bidang')->latest();

        if ($request->filled('status') && in_array($request->status, PengajuanPublik::STATUS, true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(fn ($w) => $w->where('nama', 'like', "%{$q}%")
                ->orWhere('nim', 'like', "%{$q}%")
                ->orWhere('kode', 'like', "%{$q}%"));
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        return view('admin.pengajuan-publik.index', compact('pengajuans'));
    }

    public function show(PengajuanPublik $pengajuanPublik)
    {
        $pengajuanPublik->load('bidang', 'kampus');

        return view('admin.pengajuan-publik.show', ['pengajuan' => $pengajuanPublik]);
    }

    public function updateStatus(Request $request, PengajuanPublik $pengajuanPublik, SinkronPengajuanPublik $sinkron)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', PengajuanPublik::STATUS)],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $bidang = $pengajuanPublik->bidang;

        // Saat baru diterima, pastikan kuota pada periode tersebut masih cukup.
        if ($validated['status'] === PengajuanPublik::STATUS_DITERIMA
            && $pengajuanPublik->status !== PengajuanPublik::STATUS_DITERIMA
            && $bidang && $pengajuanPublik->tanggal_mulai) {
            $terpakai = SinkronPengajuanPublik::terpakai(
                $bidang,
                $pengajuanPublik->tanggal_mulai->toDateString(),
                $pengajuanPublik->tanggal_selesai->toDateString(),
                $pengajuanPublik->id
            );

            if ($terpakai + $pengajuanPublik->jumlahOrang() > $bidang->kuota) {
                throw ValidationException::withMessages([
                    'status' => 'Kuota bidang ' . $bidang->nama_bidang . ' pada periode ini tidak cukup untuk '
                        . $pengajuanPublik->jumlahOrang() . ' orang.',
                ]);
            }
        }

        $pengajuanPublik->update($validated + ['status_diubah_at' => now()]);

        // Diterima -> buat pengajuan di akun mahasiswa (yang NIM-nya sudah terdaftar).
        // Perubahan lain -> ikuti statusnya pada pengajuan yang sudah dibuat.
        $dibuat = $sinkron->untukPengajuanPublik($pengajuanPublik);
        $sinkron->ikutiStatus($pengajuanPublik);

        $pesan = 'Status pengajuan berhasil diperbarui.';
        if ($dibuat > 0) {
            $pesan .= " Pengajuan otomatis dibuat untuk {$dibuat} mahasiswa yang sudah punya akun.";
        }

        return redirect()->route('admin.pengajuan-publik.show', $pengajuanPublik)->with('success', $pesan);
    }

    /** Buka berkas dari disk privat (hanya admin). */
    public function berkas(PengajuanPublik $pengajuanPublik, string $jenis)
    {
        $path = match ($jenis) {
            'khs' => $pengajuanPublik->file_khs,
            'surat' => $pengajuanPublik->file_surat_pengajuan,
            default => abort(404),
        };

        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Berkas tidak ditemukan.');

        // Nama file dibersihkan, karena NIM bisa mengandung karakter seperti "/"
        $namaFile = preg_replace('/[^A-Za-z0-9._-]/', '-', strtoupper($jenis) . '-' . $pengajuanPublik->nim) . '.pdf';

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $namaFile . '"',
        ]);
    }

    /** Buka KHS anggota kelompok (disk privat, hanya admin). */
    public function berkasAnggota(PengajuanPublik $pengajuanPublik, int $index)
    {
        $anggota = $pengajuanPublik->anggota[$index] ?? abort(404);
        $path = $anggota['file_khs'] ?? null;

        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Berkas tidak ditemukan.');

        $namaFile = preg_replace('/[^A-Za-z0-9._-]/', '-', 'KHS-' . $anggota['nim']) . '.pdf';

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $namaFile . '"',
        ]);
    }
}