<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Seksi;
use Illuminate\Database\Seeder;

class SeksiSeeder extends Seeder
{
    /**
     * Seksi / subbagian per bidang. Kunci = slug bidang (lihat BidangSeeder).
     * Bidang TIK mencakup Bidang Infrastruktur TIK dan Bidang Aplikasi Informatika.
     */
    public const DAFTAR = [
        'sekretariat' => [
            'Subbagian Umum dan Kepegawaian',
            'Subbagian Keuangan dan Perencanaan',
        ],
        'informasi-dan-komunikasi-publik' => [
            'Seksi Pengelolaan Informasi dan Opini Publik',
            'Seksi Pengelolaan Komunikasi Publik dan Media',
            'Seksi Layanan Informasi Publik (PPID)',
        ],
        'teknologi-informasi-dan-komunikasi' => [
            // Bidang Infrastruktur TIK
            'Seksi Jaringan dan Infrastruktur',
            'Seksi Pusat Data',
            'Seksi Pemeliharaan dan Keamanan Perangkat',
            // Bidang Aplikasi Informatika
            'Seksi Pengembangan Aplikasi',
            'Seksi Tata Kelola dan Arsitektur SPBE',
            'Seksi Layanan dan Pengelolaan Data Aplikasi',
        ],
        'statistika-dan-persandian' => [
            'Seksi Statistik Sektoral',
            'Seksi Persandian dan Keamanan Informasi',
            'Seksi Pengolahan Data dan Pelaporan',
        ],
    ];

    public function run(): void
    {
        foreach (self::DAFTAR as $slug => $daftarSeksi) {
            $bidang = Bidang::where('slug', $slug)->first();

            if (! $bidang) {
                continue;
            }

            foreach ($daftarSeksi as $nama) {
                Seksi::firstOrCreate([
                    'bidang_id' => $bidang->id,
                    'nama_seksi' => $nama,
                ]);
            }
        }
    }
}