<?php

use Database\Seeders\SeksiSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->string('nama_seksi');
            $table->timestamps();
        });

        Schema::table('logbooks', function (Blueprint $table) {
            // Seksi / subbagian tempat kegiatan (bagian dari bidang_id)
            $table->foreignId('seksi_id')
                ->nullable()
                ->after('bidang_id')
                ->constrained('seksis')
                ->nullOnDelete();
        });

        // Isi data seksi untuk bidang yang sudah ada
        (new SeksiSeeder)->run();
    }

    public function down(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('seksi_id');
        });

        Schema::dropIfExists('seksis');
    }
};