<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_peserta', function (Blueprint $table) {
            $table->string('nama_lengkap', 100)->nullable()->after('user_id');
        });

        DB::table('profil_peserta')
            ->join('users', 'users.id', '=', 'profil_peserta.user_id')
            ->select('profil_peserta.id', 'users.name')
            ->orderBy('profil_peserta.id')
            ->chunk(100, function ($profiles) {
                foreach ($profiles as $profile) {
                    DB::table('profil_peserta')
                        ->where('id', $profile->id)
                        ->update(['nama_lengkap' => $profile->name]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('profil_peserta', function (Blueprint $table) {
            $table->dropColumn('nama_lengkap');
        });
    }
};
