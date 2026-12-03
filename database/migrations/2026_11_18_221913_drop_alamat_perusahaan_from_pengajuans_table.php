<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pengajuans', 'alamat_perusahaan')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->dropColumn('alamat_perusahaan');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('pengajuans', 'alamat_perusahaan')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->string('alamat_perusahaan')->nullable()->after('kelompok_id');
            });
        }
    }
};