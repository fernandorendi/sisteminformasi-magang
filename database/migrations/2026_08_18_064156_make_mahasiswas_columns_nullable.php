<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->foreignId('kampus_id')->nullable()->change();
            $table->string('nim')->nullable()->change();
            $table->string('prodi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->foreignId('kampus_id')->nullable(false)->change();
            $table->string('nim')->nullable(false)->change();
            $table->string('prodi')->nullable(false)->change();
        });
    }
};