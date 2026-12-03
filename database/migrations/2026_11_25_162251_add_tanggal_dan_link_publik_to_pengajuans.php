<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_publiks', function (Blueprint $table) {
            $table->date('tanggal_mulai')->nullable()->after('bidang_id');
            $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
        });

        Schema::table('pengajuans', function (Blueprint $table) {
            // Asal pengajuan: diisi bila dibuat otomatis dari pengajuan di landing page
            $table->foreignId('pengajuan_publik_id')->nullable()->after('kelompok_id')
                ->constrained('pengajuan_publiks')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pengajuan_publik_id');
        });

        Schema::table('pengajuan_publiks', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai', 'tanggal_selesai']);
        });
    }
};