<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('kelompoks', 'nama_kelompok')) {
            Schema::table('kelompoks', function (Blueprint $table) {
                $table->string('nama_kelompok')->nullable()->after('id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kelompoks', 'nama_kelompok')) {
            Schema::table('kelompoks', function (Blueprint $table) {
                $table->dropColumn('nama_kelompok');
            });
        }
    }
};