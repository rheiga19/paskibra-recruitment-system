<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['profil_peserta', 'pendaftaran'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('nama_ayah')->nullable();
                $table->string('nama_ibu')->nullable();
                $table->string('nama_wali')->nullable();
            });

            foreach (['Ayah' => 'nama_ayah', 'Ibu' => 'nama_ibu', 'Wali' => 'nama_wali'] as $hubungan => $column) {
                DB::table($tableName)
                    ->where('hubungan_ortu', $hubungan)
                    ->whereNotNull('nama_ortu')
                    ->update([$column => DB::raw('nama_ortu')]);
            }
        }
    }

    public function down(): void
    {
        foreach (['profil_peserta', 'pendaftaran'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['nama_ayah', 'nama_ibu', 'nama_wali']);
            });
        }
    }
};
