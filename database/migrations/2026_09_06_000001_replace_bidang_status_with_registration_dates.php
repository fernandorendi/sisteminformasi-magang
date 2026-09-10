<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bidangs', function (Blueprint $table) {
            $table->date('tanggal_buka')->nullable()->after('deskripsi');
            $table->date('tanggal_tutup')->nullable()->after('tanggal_buka');
        });

        DB::table('bidangs')->update([
            'tanggal_buka' => '2026-01-01',
            'tanggal_tutup' => '2026-12-31',
        ]);

        Schema::table('bidangs', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }

    public function down(): void
    {
        Schema::table('bidangs', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('jumlah_pendaftar');
            $table->dropColumn(['tanggal_buka', 'tanggal_tutup']);
        });
    }
};
