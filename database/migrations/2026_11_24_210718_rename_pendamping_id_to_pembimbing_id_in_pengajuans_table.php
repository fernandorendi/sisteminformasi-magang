<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pengajuans', 'pembimbing_id')) {
            return; // sudah ada, tidak perlu apa-apa
        }

        if (Schema::hasColumn('pengajuans', 'pendamping_id')) {
            // Kolom lama masih ada: cukup ganti nama
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->renameColumn('pendamping_id', 'pembimbing_id');
            });

            return;
        }

        // Kolom belum ada sama sekali: buat baru
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->foreignId('pembimbing_id')->nullable()->after('bidang_id')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengajuans', 'pembimbing_id')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->dropConstrainedForeignId('pembimbing_id');
            });
        }
    }
};