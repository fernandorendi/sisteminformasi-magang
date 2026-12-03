<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_publiks', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuan_publiks', 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->nullable();
            }
            if (! Schema::hasColumn('pengajuan_publiks', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable();
            }
        });

        // Nama kelompok tidak diisi lagi dari landing page, jadi harus boleh kosong.
        if (Schema::hasColumn('pengajuan_publiks', 'nama_kelompok')) {
            Schema::table('pengajuan_publiks', function (Blueprint $table) {
                $table->string('nama_kelompok', 100)->nullable()->change();
            });
        }

        if (! Schema::hasColumn('pengajuans', 'pengajuan_publik_id')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->foreignId('pengajuan_publik_id')->nullable()
                    ->constrained('pengajuan_publiks')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Dibiarkan kosong: migrasi ini hanya memastikan kolom tersedia.
    }
};