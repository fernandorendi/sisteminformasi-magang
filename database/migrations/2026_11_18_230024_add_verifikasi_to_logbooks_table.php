<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            // menunggu | disetujui | revisi
            $table->string('status')->default('menunggu')->after('file_bukti');
            $table->text('catatan_pembimbing')->nullable()->after('status');
            $table->foreignId('diverifikasi_oleh')->nullable()->after('catatan_pembimbing')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable()->after('diverifikasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diverifikasi_oleh');
            $table->dropColumn(['status', 'catatan_pembimbing', 'diverifikasi_pada']);
        });
    }
};