<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'user_id', 'rekrutmen_id', 'no_pendaftaran',
        'nama_lengkap', 'nik', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'no_hp', 'alamat_lengkap',
        'provinsi_nama', 'kabupaten_nama', 'kecamatan_nama', 'desa_nama',
        'tinggi_badan', 'berat_badan',
        'nama_sekolah', 'jenjang', 'kelas', 'nilai_rata',
        'nama_ortu', 'hp_ortu', 'hubungan_ortu', 'prestasi',
        'nama_ayah', 'nama_ibu', 'nama_wali',
        'nama_kontak', 'hubungan_kontak',
        'kontak_dihubungi',
        'status', 'catatan_admin', 'is_lulus_final', 'nilai_akhir', 'tanggal_lulus_final',
    ];

    protected $casts = [
        'tanggal_lahir'       => 'date',
        'is_lulus_final'      => 'boolean',
        'tanggal_lulus_final' => 'datetime',
        'nilai_rata'          => 'float',
        'nilai_akhir'         => 'float',
        'kontak_dihubungi'    => 'array',
    ];

    public const STATUS = [
        'menunggu'     => 'Menunggu Verifikasi',
        'diverifikasi' => 'Sudah Diverifikasi',
        'lulus'        => 'Lulus',
        'tidak_lulus'  => 'Tidak Lulus',
    ];

    public const STATUS_COLOR = [
        'menunggu'     => 'yellow',
        'diverifikasi' => 'blue',
        'lulus'        => 'green',
        'tidak_lulus'  => 'red',
    ];

    // ─── Relasi ───────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rekrutmen()
    {
        return $this->belongsTo(Rekrutmen::class);
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenPendaftaran::class);
    }

    public function hasilSeleksi()
    {
        return $this->hasMany(SeleksiHasil::class);
    }

    // Relasi absensi — dipakai di rekap absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'pendaftaran_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────

    public static function generateNoPendaftaran(int $id, int $tahun): string
    {
        return 'PSK-' . $tahun . '-' . str_pad($id, 5, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLOR[$this->status] ?? 'gray';
    }

    public function getHasilAkhirDiumumkanAttribute(): bool
    {
        return (bool) ($this->rekrutmen?->is_hasil_akhir_diumumkan ?? false);
    }

    public function getStatusPesertaAttribute(): string
    {
        if (!$this->hasil_akhir_diumumkan && in_array($this->status, ['lulus', 'tidak_lulus'], true)) {
            return 'diverifikasi';
        }

        return $this->status;
    }

    public function getUmurAttribute(): ?int
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->age : null;
    }

    public function hitungNilaiAkhirSeleksi(?Collection $tahapIds = null): ?float
    {
        $tahapIds ??= SeleksiTahap::where('rekrutmen_id', $this->rekrutmen_id)
            ->tahapPenilaian()
            ->pluck('id');

        if ($tahapIds->isEmpty()) {
            return null;
        }

        $nilaiTahap = $this->hasilSeleksi()
            ->whereIn('seleksi_tahap_id', $tahapIds)
            ->whereNotNull('nilai_total')
            ->pluck('nilai_total')
            ->map(fn ($nilai) => (float) $nilai)
            ->all();

        return SeleksiHasil::nilaiAkhirJikaLengkap($nilaiTahap, $tahapIds->count());
    }

    public function perbaruiKelulusanDariRataRata(?float $nilaiAkhir): void
    {
        $data = ['nilai_akhir' => $nilaiAkhir];

        if ($nilaiAkhir !== null) {
            $lulus = SeleksiHasil::lulusDariNilaiAkhir($nilaiAkhir);
            $data += [
                'is_lulus_final' => $lulus,
                'status' => $lulus ? 'lulus' : 'tidak_lulus',
                'tanggal_lulus_final' => $lulus ? ($this->tanggal_lulus_final ?? now()) : null,
            ];
        } elseif ($this->nilai_akhir !== null || $this->is_lulus_final) {
            $data += [
                'is_lulus_final' => false,
                'status' => 'diverifikasi',
                'tanggal_lulus_final' => null,
            ];
        }

        $this->update($data);
    }

    public static function perbaruiNilaiAkhirUntukRekrutmen(int $rekrutmenId): void
    {
        $tahapIds = SeleksiTahap::where('rekrutmen_id', $rekrutmenId)
            ->tahapPenilaian()
            ->pluck('id');

        self::where('rekrutmen_id', $rekrutmenId)->chunkById(100, function ($pendaftarans) use ($tahapIds) {
            foreach ($pendaftarans as $pendaftaran) {
                $nilaiAkhir = $pendaftaran->hitungNilaiAkhirSeleksi($tahapIds);
                $pendaftaran->perbaruiKelulusanDariRataRata($nilaiAkhir);
            }
        });
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeDiverifikasi($query)
    {
        return $query->where('status', 'diverifikasi');
    }

    public function scopeDapatDinilai($query)
    {
        return $query->where(function ($query) {
            $query->where('status', 'diverifikasi')
                ->orWhereNotNull('nilai_akhir');
        });
    }

    public function scopeLulus($query)
    {
        return $query->where('is_lulus_final', true);
    }

    public function scopePutra($query)
    {
        return $query->where('jenis_kelamin', 'L');
    }

    public function scopePutri($query)
    {
        return $query->where('jenis_kelamin', 'P');
    }
}