<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->string('nama_ortu')->nullable()->change();
            $table->string('hp_ortu')->nullable()->change();
            $table->enum('hubungan_ortu', ['Ayah', 'Ibu', 'Wali'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->string('nama_ortu')->nullable(false)->change();
            $table->string('hp_ortu')->nullable(false)->change();
            $table->enum('hubungan_ortu', ['Ayah', 'Ibu', 'Wali'])->nullable(false)->change();
        });
    }
};
