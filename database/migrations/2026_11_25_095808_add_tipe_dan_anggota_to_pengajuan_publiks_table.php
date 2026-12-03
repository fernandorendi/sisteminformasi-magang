<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_publiks', function (Blueprint $table) {
            // individu | kelompok (pemohon utama = ketua kelompok)
            $table->string('tipe', 20)->default('individu')->after('kode');
            // [{nim, nama, file_khs}, ...] khusus kelompok
            $table->json('anggota')->nullable()->after('file_surat_pengajuan');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_publiks', function (Blueprint $table) {
            $table->dropColumn(['tipe', 'anggota']);
        });
    }
};