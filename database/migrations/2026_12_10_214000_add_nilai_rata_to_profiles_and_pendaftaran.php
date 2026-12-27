<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_peserta', function (Blueprint $table) {
            $table->decimal('nilai_rata', 5, 2)->nullable();
        });

        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->decimal('nilai_rata', 5, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn('nilai_rata');
        });

        Schema::table('profil_peserta', function (Blueprint $table) {
            $table->dropColumn('nilai_rata');
        });
    }
};
