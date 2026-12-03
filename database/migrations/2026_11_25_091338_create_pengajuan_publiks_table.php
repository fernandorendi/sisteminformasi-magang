<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_publiks', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();          // kode pelacakan untuk cek status
            $table->string('nim', 50);
            $table->string('nama', 150);
            $table->foreignId('kampus_id')->nullable()->constrained('kampus')->nullOnDelete();
            $table->string('universitas', 150);            // nama universitas/kampus (snapshot)
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->string('file_khs');
            $table->string('file_surat_pengajuan');
            // menunggu | diproses | diterima | ditolak
            $table->string('status', 20)->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('status_diubah_at')->nullable();
            $table->timestamps();

            $table->index(['nim', 'bidang_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_publiks');
    }
};