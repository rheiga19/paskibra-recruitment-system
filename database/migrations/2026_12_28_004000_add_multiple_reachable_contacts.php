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
                $table->json('kontak_dihubungi')->nullable();
            });

            DB::table($tableName)->orderBy('id')->chunk(100, function ($rows) use ($tableName) {
                foreach ($rows as $row) {
                    $sources = [
                        [$row->nama_kontak, $row->hubungan_kontak, $row->hp_ortu],
                        [$row->nama_ortu, $row->hubungan_ortu, $row->hp_ortu],
                        [$row->nama_ayah, 'Ayah', null],
                        [$row->nama_ibu, 'Ibu', null],
                        [$row->nama_wali, 'Wali', null],
                    ];
                    $contacts = [];
                    $seenNames = [];

                    foreach ($sources as [$name, $relationship, $phone]) {
                        $name = trim((string) $name);
                        $relationship = trim((string) $relationship);
                        $phone = trim((string) $phone);

                        if ($name === '' && $relationship === '' && $phone === '') {
                            continue;
                        }

                        $nameKey = mb_strtolower($name);
                        if ($name !== '' && in_array($nameKey, $seenNames, true)) {
                            continue;
                        }

                        $contacts[] = [
                            'nama' => $name !== '' ? $name : null,
                            'hubungan' => $relationship !== '' ? $relationship : null,
                            'telepon' => $phone !== '' ? $phone : null,
                        ];

                        if ($name !== '') {
                            $seenNames[] = $nameKey;
                        }

                        if (count($contacts) === 4) {
                            break;
                        }
                    }

                    if ($contacts !== []) {
                        DB::table($tableName)
                            ->where('id', $row->id)
                            ->update(['kontak_dihubungi' => json_encode($contacts, JSON_UNESCAPED_UNICODE)]);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['profil_peserta', 'pendaftaran'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('kontak_dihubungi');
            });
        }
    }
};
