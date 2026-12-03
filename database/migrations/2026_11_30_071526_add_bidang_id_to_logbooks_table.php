<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            // Bidang tempat kegiatan dilakukan (mahasiswa boleh berpindah-pindah bidang)
            $table->foreignId('bidang_id')
                ->nullable()
                ->after('pengajuan_id')
                ->constrained('bidangs')
                ->nullOnDelete();
        });

        // Logbook lama: isi dengan bidang pada pengajuannya
        DB::table('logbooks')->update([
            'bidang_id' => DB::raw('(select bidang_id from pengajuans where pengajuans.id = logbooks.pengajuan_id)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bidang_id');
        });
    }
};