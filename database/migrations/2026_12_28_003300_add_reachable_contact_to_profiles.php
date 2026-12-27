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
                $table->string('nama_kontak')->nullable();
                $table->string('hubungan_kontak', 50)->nullable();
            });

            DB::table($tableName)
                ->whereNotNull('nama_ortu')
                ->update([
                    'nama_kontak' => DB::raw('nama_ortu'),
                    'hubungan_kontak' => DB::raw('hubungan_ortu'),
                ]);

            $legacyRows = DB::table($tableName)
                ->whereNull('nama_kontak')
                ->where(function ($query) {
                    $query->whereNotNull('nama_ayah')
                        ->orWhereNotNull('nama_ibu')
                        ->orWhereNotNull('nama_wali');
                })
                ->select('id', 'nama_ayah', 'nama_ibu', 'nama_wali')
                ->orderBy('id')
                ->get();

            foreach ($legacyRows as $row) {
                $names = array_filter([
                    'Ayah' => $row->nama_ayah,
                    'Ibu' => $row->nama_ibu,
                    'Wali' => $row->nama_wali,
                ]);

                if (count($names) === 1) {
                    DB::table($tableName)->where('id', $row->id)->update([
                        'nama_kontak' => reset($names),
                        'hubungan_kontak' => key($names),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        foreach (['profil_peserta', 'pendaftaran'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['nama_kontak', 'hubungan_kontak']);
            });
        }
    }
};
