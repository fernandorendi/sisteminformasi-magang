<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuans', 'registrasi_at')) {
                $table->timestamp('registrasi_at')->nullable();
            }
            if (! Schema::hasColumn('pengajuans', 'persetujuan_pembimbing')) {
                // null = belum ada pembimbing | menunggu | disetujui | ditolak
                $table->string('persetujuan_pembimbing', 20)->nullable();
            }
            if (! Schema::hasColumn('pengajuans', 'catatan_pembimbing')) {
                $table->text('catatan_pembimbing')->nullable();
            }
            if (! Schema::hasColumn('pengajuans', 'persetujuan_pada')) {
                $table->timestamp('persetujuan_pada')->nullable();
            }
        });

        // Data lama: yang sudah diterima dianggap sudah registrasi,
        // yang sudah punya pembimbing dianggap sudah disetujui.
        DB::table('pengajuans')
            ->whereIn('status', ['diterima', 'selesai'])
            ->whereNull('registrasi_at')
            ->update(['registrasi_at' => now()]);

        DB::table('pengajuans')
            ->whereNotNull('pembimbing_id')
            ->whereNull('persetujuan_pembimbing')
            ->update(['persetujuan_pembimbing' => 'disetujui', 'persetujuan_pada' => now()]);
    }

    public function down(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            foreach (['registrasi_at', 'persetujuan_pembimbing', 'catatan_pembimbing', 'persetujuan_pada'] as $kolom) {
                if (Schema::hasColumn('pengajuans', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};