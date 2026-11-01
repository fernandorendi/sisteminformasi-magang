<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelompoks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelompok');
            $table->foreignId('ketua_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::table('pengajuans', function (Blueprint $table) {
            // null = pengajuan individu
            $table->foreignId('kelompok_id')->nullable()->after('bidang_id')
                ->constrained('kelompoks')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelompok_id');
        });

        Schema::dropIfExists('kelompoks');
    }
};