<?php

namespace App\Console\Commands;

use App\Models\Bidang;
use Illuminate\Console\Command;

class SyncBidangKuota extends Command
{
    protected $signature = 'bidang:sync-kuota';
    protected $description = 'Sinkronkan ulang jumlah_pendaftar pada semua bidang berdasarkan data pengajuan sebenarnya';

    public function handle(): int
    {
        $bidangs = Bidang::all();

        if ($bidangs->isEmpty()) {
            $this->warn('Belum ada data bidang magang.');
            return self::SUCCESS;
        }

        $this->info('Memulai sinkronisasi kuota untuk ' . $bidangs->count() . ' bidang...');
        $this->newLine();

        foreach ($bidangs as $bidang) {
            $before = $bidang->jumlah_pendaftar;
            $bidang->refreshPendaftarCount();
            $bidang->refresh();

            $status = $before === $bidang->jumlah_pendaftar ? 'tidak berubah' : 'DIPERBAIKI';

            $this->line("  {$bidang->nama_bidang}: {$before} -> {$bidang->jumlah_pendaftar}  [{$status}]");
        }

        $this->newLine();

        $pengajuanTanpaBidang = \App\Models\Pengajuan::whereNull('bidang_id')->count();
        if ($pengajuanTanpaBidang > 0) {
            $this->warn("Perhatian: ditemukan {$pengajuanTanpaBidang} data pengajuan tanpa bidang_id (tidak terhitung ke kuota manapun).");
        }

        $this->info('Sinkronisasi selesai.');

        return self::SUCCESS;
    }
}