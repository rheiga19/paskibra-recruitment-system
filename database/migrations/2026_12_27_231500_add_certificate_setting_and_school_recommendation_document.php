<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->boolean('sertifikat_aktif')->default(true);
        });

        Schema::table('dokumen_peserta', function (Blueprint $table) {
            $table->enum('jenis', [
                'foto_4x6',
                'sertifikat',
                'surat_sehat',
                'surat_izin_ortu',
                'surat_rekomendasi',
            ])->change();
        });

        Schema::table('dokumen_pendaftaran', function (Blueprint $table) {
            $table->enum('jenis', [
                'foto_4x6',
                'sertifikat',
                'surat_sehat',
                'surat_izin_ortu',
                'surat_rekomendasi',
            ])->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn('sertifikat_aktif');
        });
    }
};
