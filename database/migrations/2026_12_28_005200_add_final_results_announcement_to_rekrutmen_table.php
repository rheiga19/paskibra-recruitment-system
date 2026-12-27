<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rekrutmen', function (Blueprint $table) {
            $table->boolean('is_hasil_akhir_diumumkan')->default(false);
            $table->timestamp('tanggal_pengumuman_hasil_akhir')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rekrutmen', function (Blueprint $table) {
            $table->dropColumn(['is_hasil_akhir_diumumkan', 'tanggal_pengumuman_hasil_akhir']);
        });
    }
};
