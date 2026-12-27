<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeleksiTahap extends Model
{
    protected $table = 'seleksi_tahap';

    public const NAMA_TAHAP_PENILAIAN = [
        'Tes Kebangsaan',
        'Tes PBB',
        'Tes Fisik',
        'Wawancara',
    ];

    protected $fillable = [
        'rekrutmen_id',
        'nama',
        'deskripsi',
        'urutan',
        'komponen_nilai',
        'passing_grade',
        'is_aktif',
        'is_diumumkan',
        'is_tahap_final',
        'tanggal_pengumuman',
    ];

    protected $casts = [
        'komponen_nilai'     => 'array',
        'passing_grade'      => 'float',
        'is_aktif'           => 'boolean',
        'is_diumumkan'       => 'boolean',
        'is_tahap_final'     => 'boolean',
        'tanggal_pengumuman' => 'datetime',
    ];

    // ─── Relasi ───────────────────────────────────────────────────
    public function rekrutmen()
    {
        return $this->belongsTo(Rekrutmen::class);
    }

    public function hasil()
    {
        return $this->hasMany(SeleksiHasil::class);
    }

    // Alias — dipakai di destroyTahap() SeleksiController
    public function hasilSeleksi()
    {
        return $this->hasMany(SeleksiHasil::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────
    public function jumlahLolos(): int
    {
        return $this->hasil()->where('status', 'lolos')->count();
    }

    public function jumlahTidakLolos(): int
    {
        return $this->hasil()->where('status', 'tidak_lolos')->count();
    }

    public function jumlahPending(): int
    {
        return $this->hasil()->where('status', 'pending')->count();
    }

    public function isTahapAdministrasi(): bool
    {
        return in_array(strtolower(trim($this->nama)), ['administrasi', 'seleksi administrasi'], true);
    }

    public function scopeTahapPenilaian($query)
    {
        return $query->whereRaw(
            'LOWER(TRIM(nama)) NOT IN (?, ?)',
            ['administrasi', 'seleksi administrasi']
        );
    }

    public static function komponenUntukNama(string $nama): array
    {
        $nama = strtolower(trim($nama));
        $komponen = [];

        if (str_contains($nama, 'kebangsaan')) {
            $komponen[] = ['key' => 'kebangsaan', 'label' => 'Tes Kebangsaan'];
        }
        if (str_contains($nama, 'fisik')) {
            $komponen = array_merge($komponen, [
                ['key' => 'push_up', 'label' => 'Push Up'],
                ['key' => 'lari', 'label' => 'Lari'],
                ['key' => 'sit_up', 'label' => 'Sit Up'],
            ]);
        }
        if (str_contains($nama, 'pbb')) {
            $komponen[] = ['key' => 'pbb', 'label' => 'PBB'];
        }
        if (str_contains($nama, 'wawancara')) {
            $komponen[] = ['key' => 'wawancara', 'label' => 'Wawancara'];
        }
        if (str_contains($nama, 'tiu')) {
            $komponen[] = ['key' => 'tiu', 'label' => 'TIU'];
        }
        if (str_contains($nama, 'pancasila')) {
            $komponen[] = ['key' => 'pancasila', 'label' => 'Pancasila'];
        }

        return $komponen ?: [[
            'key' => 'nilai_tahap',
            'label' => trim($nama) ?: 'Nilai Tahap',
        ]];
    }

    public function getKomponenPenilaianAttribute(): array
    {
        return $this->komponen_nilai ?: self::komponenUntukNama($this->nama);
    }
}