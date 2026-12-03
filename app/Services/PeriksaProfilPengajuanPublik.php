<?php

namespace App\Services;

use App\Models\Kampus;
use App\Models\Mahasiswa;
use App\Models\PengajuanPublik;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Memeriksa NIM & kampus di Profil Saya terhadap pengajuan landing page yang sudah diterima.
 * Pemohon dikenali dari nama akun + NIM.
 */
class PeriksaProfilPengajuanPublik
{
    /**
     * @return array<string, string> Pesan galat per field ('nim' / 'kampus_id'). Kosong jika sesuai
     *                               atau tidak ada pengajuan landing page yang terkait dengan akun ini.
     */
    public function periksa(User $user, string $nim, int $kampusId): array
    {
        $publiks = PengajuanPublik::with('kampus')
            ->where('status', PengajuanPublik::STATUS_DITERIMA)
            ->get();

        if ($publiks->isEmpty()) {
            return [];
        }

        $kampus = Kampus::find($kampusId);
        $nimInput = $this->rapikanNim($nim);

        // ---- 1) NIM yang diisi ada di pengajuan yang diterima ----
        $cocokNim = [];
        foreach ($publiks as $publik) {
            foreach ($publik->semuaPeserta() as $peserta) {
                if ($this->rapikanNim($peserta['nim']) === $nimInput) {
                    $cocokNim[] = [$publik, $peserta];
                }
            }
        }

        if ($cocokNim) {
            // NIM benar + kampus benar -> aman
            foreach ($cocokNim as [$publik, $peserta]) {
                if ($this->kampusCocok($publik, $kampus)) {
                    return [];
                }
            }

            // NIM benar tetapi kampus salah (dan namanya memang pemohon tersebut)
            foreach ($cocokNim as [$publik, $peserta]) {
                if ($this->namaMirip($peserta['nama'], $user->name)) {
                    $namaKampus = $publik->kampus->nama_kampus ?? $publik->universitas;

                    return [
                        'kampus_id' => 'Kampus tidak sesuai dengan pengajuan magang Anda dari beranda. '
                            . 'Pilih kampus yang sama dengan yang Anda isi saat mengajukan (' . $namaKampus . ').',
                    ];
                }
            }

            // NIM sama tetapi orangnya berbeda (misalnya beda kampus) -> bukan pemohon ini
            return [];
        }

        // ---- 2) NIM tidak ditemukan, tetapi nama + kampus cocok dengan seorang pemohon ----
        foreach ($publiks as $publik) {
            if (! $this->kampusCocok($publik, $kampus)) {
                continue;
            }

            foreach ($publik->semuaPeserta() as $peserta) {
                if (! $this->namaMirip($peserta['nama'], $user->name)) {
                    continue;
                }

                // Pemohon ini sudah punya akun lain -> user ini hanya kebetulan bernama sama
                $dimilikiAkunLain = Mahasiswa::where('nim', $peserta['nim'])
                    ->where('user_id', '!=', $user->id)
                    ->exists();

                if ($dimilikiAkunLain) {
                    continue;
                }

                return [
                    'nim' => 'NIM tidak sesuai dengan pengajuan magang Anda dari beranda. '
                        . 'Isi NIM yang sama dengan yang Anda tulis saat mengajukan.'
                        . $this->petunjukNim($peserta['nim']),
                ];
            }
        }

        return [];
    }

    private function kampusCocok(PengajuanPublik $publik, ?Kampus $kampus): bool
    {
        if (! $kampus) {
            return false;
        }

        // Pengajuan dengan kampus dari daftar: bandingkan ID
        if ($publik->kampus_id) {
            return (int) $publik->kampus_id === (int) $kampus->id;
        }

        // Pengajuan dengan kampus "Lainnya": bandingkan nama
        return $this->normalisasi($publik->universitas) === $this->normalisasi($kampus->nama_kampus);
    }

    private function namaMirip(?string $a, ?string $b): bool
    {
        $a = $this->normalisasi($a);
        $b = $this->normalisasi($b);

        if ($a === '' || $b === '') {
            return false;
        }

        if ($a === $b) {
            return true;
        }

        // Salah satu memuat yang lain secara utuh per kata (mis. "feran" dan "feran aditya")
        [$pendek, $panjang] = mb_strlen($a) <= mb_strlen($b) ? [$a, $b] : [$b, $a];

        return mb_strlen($pendek) >= 3
            && str_contains(' ' . $panjang . ' ', ' ' . $pendek . ' ');
    }

    private function normalisasi(?string $teks): string
    {
        return Str::of((string) $teks)
            ->lower()
            ->replaceMatches('/[^a-z0-9\s]/', ' ')
            ->squish()
            ->toString();
    }

    private function rapikanNim(?string $nim): string
    {
        return strtoupper(trim((string) $nim));
    }

    /** Petunjuk sebagian NIM (2 karakter awal & akhir) tanpa membuka NIM seutuhnya. */
    private function petunjukNim(string $nim): string
    {
        $nim = trim($nim);

        if (strlen($nim) < 6) {
            return '';
        }

        return ' Petunjuk: NIM pengajuan Anda diawali "' . substr($nim, 0, 2)
            . '" dan diakhiri "' . substr($nim, -2) . '".';
    }
}