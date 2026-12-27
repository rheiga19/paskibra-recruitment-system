<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $stageIdsByRekrutmen = DB::table('seleksi_tahap')
            ->whereRaw('LOWER(TRIM(nama)) NOT IN (?, ?)', ['administrasi', 'seleksi administrasi'])
            ->get(['id', 'rekrutmen_id'])
            ->groupBy('rekrutmen_id')
            ->map(fn ($rows) => $rows->pluck('id'));
        $allStageIds = $stageIdsByRekrutmen->flatten()->unique()->values();

        DB::table('pendaftaran')->orderBy('id')->chunkById(100, function ($pendaftarans) use ($stageIdsByRekrutmen, $allStageIds) {
            $hasilByPendaftaran = $allStageIds->isEmpty()
                ? collect()
                : DB::table('seleksi_hasil')
                    ->whereIn('pendaftaran_id', $pendaftarans->pluck('id'))
                    ->whereIn('seleksi_tahap_id', $allStageIds)
                    ->whereNotNull('nilai_total')
                    ->get(['pendaftaran_id', 'seleksi_tahap_id', 'nilai_total'])
                    ->groupBy('pendaftaran_id');

            foreach ($pendaftarans as $pendaftaran) {
                $stageIds = $stageIdsByRekrutmen->get($pendaftaran->rekrutmen_id, collect());
                $hasil = $hasilByPendaftaran->get($pendaftaran->id, collect())
                    ->filter(fn ($row) => $stageIds->contains($row->seleksi_tahap_id));

                if ($stageIds->isNotEmpty() && $hasil->count() === $stageIds->count()) {
                    $nilaiAkhir = round($hasil->avg('nilai_total'), 2);
                    $lulus = $nilaiAkhir >= 70;

                    DB::table('pendaftaran')->where('id', $pendaftaran->id)->update([
                        'nilai_akhir' => $nilaiAkhir,
                        'is_lulus_final' => $lulus,
                        'status' => $lulus ? 'lulus' : 'tidak_lulus',
                        'tanggal_lulus_final' => $lulus
                            ? ($pendaftaran->tanggal_lulus_final ?? now())
                            : null,
                    ]);
                } elseif (
                    $pendaftaran->nilai_akhir !== null
                    || $pendaftaran->is_lulus_final
                    || $pendaftaran->status === 'lulus'
                    || ($pendaftaran->status === 'tidak_lulus' && $hasil->isNotEmpty())
                ) {
                    DB::table('pendaftaran')->where('id', $pendaftaran->id)->update([
                        'nilai_akhir' => null,
                        'is_lulus_final' => false,
                        'status' => 'diverifikasi',
                        'tanggal_lulus_final' => null,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
    }
};
