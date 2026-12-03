<?php

namespace App\Services;

use App\Models\Bidang;
use App\Models\Kelompok;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\PengajuanPublik;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Menyambungkan pengajuan dari landing page dengan akun mahasiswa (dicocokkan lewat NIM).
 * Pengajuan landing yang berstatus "diterima" otomatis menjadi pengajuan berstatus
 * "diterima" di fitur mahasiswa, sehingga mahasiswa tidak perlu mengisi pengajuan lagi.
 */
class SinkronPengajuanPublik
{
    /** Jumlah orang yang sudah menempati kuota bidang pada periode tertentu. */
    public static function terpakai(Bidang $bidang, string $mulai, string $selesai, ?int $kecualiPublikId = null): int
    {
        $pengajuan = $bidang->pengajuans()
            ->whereIn('status', ['diajukan', 'diterima'])
            ->where('tanggal_mulai', '<=', $selesai)
            ->where('tanggal_selesai', '>=', $mulai)
            ->when($kecualiPublikId, fn ($q) => $q->where(
                fn ($w) => $w->whereNull('pengajuan_publik_id')->orWhere('pengajuan_publik_id', '!=', $kecualiPublikId)
            ))
            ->count();

        $publik = PengajuanPublik::where('bidang_id', $bidang->id)
            ->whereIn('status', [
                PengajuanPublik::STATUS_MENUNGGU,
                PengajuanPublik::STATUS_DIPROSES,
                PengajuanPublik::STATUS_DITERIMA,
            ])
            ->whereDate('tanggal_mulai', '<=', $selesai)
            ->whereDate('tanggal_selesai', '>=', $mulai)
            ->when($kecualiPublikId, fn ($q) => $q->where('id', '!=', $kecualiPublikId))
            ->get();

        $orangPublik = $publik->sum(fn (PengajuanPublik $p) => $p->jumlahOrang());

        // Yang sudah menjadi Pengajuan mahasiswa sudah terhitung di $pengajuan.
        $sudahTerhitung = Pengajuan::whereIn('pengajuan_publik_id', $publik->pluck('id'))
            ->whereIn('status', ['diajukan', 'diterima'])
            ->count();

        return max($pengajuan + $orangPublik - $sudahTerhitung, 0);
    }

    /** Dipanggil saat admin menerima pengajuan landing: buat pengajuan untuk NIM yang sudah punya akun. */
    public function untukPengajuanPublik(PengajuanPublik $publik): int
    {
        if ($publik->status !== PengajuanPublik::STATUS_DITERIMA) {
            return 0;
        }

        $dibuat = 0;
        foreach ($publik->semuaPeserta() as $peserta) {
            $mahasiswa = Mahasiswa::where('nim', $peserta['nim'])->first();

            if ($mahasiswa && $this->buat($publik, $mahasiswa, $peserta)) {
                $dibuat++;
            }
        }

        $this->rapikanKelompok($publik);

        return $dibuat;
    }

    /** Dipanggil saat mahasiswa membuka halamannya: ambil pengajuan landing yang sudah diterima. */
    public function untukMahasiswa(?Mahasiswa $mahasiswa): int
    {
        if (! $mahasiswa || ! $mahasiswa->nim) {
            return 0;
        }

        $kandidat = PengajuanPublik::with('bidang')
            ->where('status', PengajuanPublik::STATUS_DITERIMA)
            ->whereNotNull('tanggal_mulai')
            ->whereDoesntHave('pengajuans', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))
            ->get();

        $dibuat = 0;
        foreach ($kandidat as $publik) {
            foreach ($publik->semuaPeserta() as $peserta) {
                if (strcasecmp($peserta['nim'], $mahasiswa->nim) === 0) {
                    if ($this->buat($publik, $mahasiswa, $peserta)) {
                        $dibuat++;
                        $this->rapikanKelompok($publik);
                    }
                    break;
                }
            }
        }

        return $dibuat;
    }

    /** Ikuti perubahan status admin pada pengajuan yang sudah terlanjur dibuat. */
    public function ikutiStatus(PengajuanPublik $publik): void
    {
        $statusPengajuan = match ($publik->status) {
            PengajuanPublik::STATUS_DITOLAK => 'ditolak',
            PengajuanPublik::STATUS_DITERIMA => 'diterima',
            default => 'diajukan',
        };

        Pengajuan::where('pengajuan_publik_id', $publik->id)
            ->where('status', '!=', 'selesai')
            ->update(['status' => $statusPengajuan, 'catatan_admin' => $publik->catatan_admin]);

        $publik->bidang?->refreshPendaftarCount();
    }

    private function buat(PengajuanPublik $publik, Mahasiswa $mahasiswa, array $peserta): bool
    {
        $bidang = $publik->bidang;

        if (! $bidang || ! $publik->tanggal_mulai || ! $publik->tanggal_selesai) {
            return false;
        }

        $sudahAda = Pengajuan::where('pengajuan_publik_id', $publik->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->exists();

        if ($sudahAda || $bidang->hasActiveRegistrationForStudent((int) $mahasiswa->id)) {
            return false;
        }

        DB::transaction(function () use ($publik, $mahasiswa, $peserta, $bidang): void {
            Pengajuan::create([
                'pengajuan_publik_id' => $publik->id,
                'mahasiswa_id' => $mahasiswa->id,
                'bidang_id' => $bidang->id,
                'tanggal_mulai' => $publik->tanggal_mulai->toDateString(),
                'tanggal_selesai' => $publik->tanggal_selesai->toDateString(),
                'file_khs' => $this->salin($peserta['file_khs'] ?? null, 'dokumen/khs'),
                'file_surat_pengajuan' => $this->salin($publik->file_surat_pengajuan, 'dokumen/surat'),
                'status' => 'diterima',
                'catatan_admin' => $publik->catatan_admin,
                // Sudah diverifikasi admin di landing, jadi langkah registrasi dianggap selesai.
                'registrasi_at' => now(),
            ]);

            $bidang->refreshPendaftarCount();
        });

        return true;
    }

    /** Satukan pengajuan anggota satu kelompok bila ketuanya sudah punya akun. */
    private function rapikanKelompok(PengajuanPublik $publik): void
    {
        if (! $publik->isKelompok()) {
            return;
        }

        $semua = Pengajuan::with('mahasiswa')->where('pengajuan_publik_id', $publik->id)->get();

        if ($semua->count() < 2) {
            return;
        }

        $ketua = $semua->first(fn (Pengajuan $p) => $p->mahasiswa
            && strcasecmp((string) $p->mahasiswa->nim, $publik->nim) === 0);

        if (! $ketua) {
            return;
        }

        $kelompokId = $semua->whereNotNull('kelompok_id')->first()?->kelompok_id
            ?? Kelompok::create(['ketua_id' => $ketua->mahasiswa_id])->id;

        Pengajuan::whereIn('id', $semua->pluck('id'))->update(['kelompok_id' => $kelompokId]);
    }

    /** Salin berkas dari disk privat landing ke disk publik yang dipakai fitur mahasiswa. */
    private function salin(?string $path, string $folder): ?string
    {
        if (! $path || ! Storage::disk('local')->exists($path)) {
            return null;
        }

        $tujuan = $folder . '/' . basename($path);

        if (! Storage::disk('public')->exists($tujuan)) {
            Storage::disk('public')->put($tujuan, Storage::disk('local')->get($path));
        }

        return $tujuan;
    }
}