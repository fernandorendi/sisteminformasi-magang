<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BidangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_bidang' => 'Sekretariat',
                'deskripsi' => 'Bidang administrasi, koordinasi, dan dokumentasi Kominfo Magetan.',
                'kuota' => 20,
                'jumlah_pendaftar' => 0,
                'tanggal_buka' => '2026-01-01',
                'tanggal_tutup' => '2026-12-31',
            ],
            [
                'nama_bidang' => 'Informasi dan Komunikasi Publik',
                'deskripsi' => 'Bidang komunikasi publik dan pelaksanaan informasi masyarakat.',
                'kuota' => 18,
                'jumlah_pendaftar' => 0,
                'tanggal_buka' => '2026-01-01',
                'tanggal_tutup' => '2026-12-31',
            ],
            [
                'nama_bidang' => 'Teknologi Informasi dan Komunikasi',
                'deskripsi' => 'Bidang pengelolaan teknologi, sistem, dan layanan digital.',
                'kuota' => 25,
                'jumlah_pendaftar' => 0,
                'tanggal_buka' => '2026-01-01',
                'tanggal_tutup' => '2026-12-31',
            ],
            [
                'nama_bidang' => 'Statistika dan Persandian',
                'deskripsi' => 'Bidang analisis data, statistik, dan sistem keamanan informasi.',
                'kuota' => 15,
                'jumlah_pendaftar' => 0,
                'tanggal_buka' => '2026-01-01',
                'tanggal_tutup' => '2026-12-31',
            ],
        ];

        foreach ($data as $item) {
            Bidang::firstOrCreate(
                ['slug' => Str::slug($item['nama_bidang'])],
                $item
            );
        }
    }
}