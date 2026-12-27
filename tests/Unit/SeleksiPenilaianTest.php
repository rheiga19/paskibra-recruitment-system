<?php

namespace Tests\Unit;

use App\Models\Pendaftaran;
use App\Models\Rekrutmen;
use App\Models\SeleksiHasil;
use App\Models\SeleksiTahap;
use PHPUnit\Framework\TestCase;

class SeleksiPenilaianTest extends TestCase
{
    public function test_stage_names_resolve_to_their_own_scoring_components(): void
    {
        $this->assertSame(
            ['Tes Kebangsaan', 'Tes PBB', 'Tes Fisik', 'Wawancara'],
            SeleksiTahap::NAMA_TAHAP_PENILAIAN
        );
        $this->assertSame(
            ['kebangsaan'],
            array_column(SeleksiTahap::komponenUntukNama('Tes Kebangsaan'), 'key')
        );
        $this->assertSame(
            ['push_up', 'lari', 'sit_up'],
            array_column(SeleksiTahap::komponenUntukNama('Tes Fisik'), 'key')
        );
        $this->assertSame(
            ['pbb'],
            array_column(SeleksiTahap::komponenUntukNama('Tes PBB'), 'key')
        );
        $this->assertSame(
            ['wawancara'],
            array_column(SeleksiTahap::komponenUntukNama('Wawancara'), 'key')
        );
    }

    public function test_letter_grades_use_the_configured_numeric_scale(): void
    {
        foreach (SeleksiHasil::GRADE_VALUES as $huruf => $nilai) {
            $this->assertSame($huruf, SeleksiHasil::hurufDariNilai((float) $nilai));
        }
    }

    public function test_final_score_is_only_calculated_when_every_stage_is_scored(): void
    {
        $this->assertNull(SeleksiHasil::nilaiAkhirJikaLengkap([100, 85], 4));
        $this->assertSame(83.75, SeleksiHasil::nilaiAkhirJikaLengkap([100, 85, 70, 80], 4));
    }

    public function test_final_pass_status_uses_the_average_score_threshold(): void
    {
        $this->assertTrue(SeleksiHasil::lulusDariNilaiAkhir(70));
        $this->assertFalse(SeleksiHasil::lulusDariNilaiAkhir(69.99));
        $this->assertFalse(SeleksiHasil::lulusDariNilaiAkhir(null));
    }

    public function test_participant_final_status_is_hidden_until_announcement(): void
    {
        $pendaftaran = new Pendaftaran(['status' => 'lulus']);
        $pendaftaran->setRelation('rekrutmen', new Rekrutmen([
            'is_hasil_akhir_diumumkan' => false,
        ]));
        $this->assertSame('diverifikasi', $pendaftaran->status_peserta);

        $pendaftaran->setRelation('rekrutmen', new Rekrutmen([
            'is_hasil_akhir_diumumkan' => true,
        ]));
        $this->assertSame('lulus', $pendaftaran->status_peserta);
    }
}
