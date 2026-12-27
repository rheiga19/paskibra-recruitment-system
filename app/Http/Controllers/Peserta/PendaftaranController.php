<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Rekrutmen;
use App\Models\Pendaftaran;
use App\Models\ProfilPeserta;
use App\Models\DokumenPeserta;
use App\Models\DokumenPendaftaran;
use App\Models\Pengaturan;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())
                                  ->with('rekrutmen')
                                  ->latest()
                                  ->get();

        return view('peserta.pendaftaran.index', compact('pendaftaran'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        abort_unless($pendaftaran->user_id === auth()->id(), 403);
        $pendaftaran->load('dokumen', 'rekrutmen');

        $jenisList = DokumenPeserta::JENIS;
        if (Pengaturan::ambil()->sertifikat_aktif) {
            $jenisList['sertifikat'] .= ' (Opsional)';
        } else {
            unset($jenisList['sertifikat']);
        }

        return view('peserta.pendaftaran.show', compact('pendaftaran', 'jenisList'));
    }

    public function kartu(Pendaftaran $pendaftaran)
    {
        abort_unless($pendaftaran->user_id === auth()->id(), 403);

        if (!in_array($pendaftaran->status, ['diverifikasi', 'lulus'], true)) {
            return redirect()->route('peserta.pendaftaran.show', $pendaftaran)
                             ->with('error', 'Kartu hanya bisa dicetak setelah lolos seleksi administrasi.');
        }

        $pendaftaran->loadMissing('dokumen');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('peserta.pendaftaran.kartu_pdf', compact('pendaftaran'))
            ->setPaper([0, 0, 432, 288]);

        return $pdf->download('kartu-peserta-' . $pendaftaran->no_pendaftaran . '.pdf');
    }

    public function apply(Rekrutmen $rekrutmen)
    {
        $user = auth()->user();

        if (Pendaftaran::where('user_id', $user->id)->where('rekrutmen_id', $rekrutmen->id)->exists()) {
            return redirect()->route('peserta.dashboard')
                             ->with('error', 'Kamu sudah mendaftar di rekrutmen ini.');
        }

        if (!$rekrutmen->is_aktif || now()->gt($rekrutmen->tanggal_tutup)) {
            return redirect()->route('peserta.dashboard')
                             ->with('error', 'Rekrutmen sudah ditutup.');
        }

        $profil = ProfilPeserta::where('user_id', $user->id)->first();
        if (!$this->cekProfilLengkap($profil)) {
            return redirect()->route('peserta.profil.edit')
                             ->with('error', 'Lengkapi biodata terlebih dahulu.');
        }

        $dok = $this->cekDokumen($user->id);
        if (in_array(false, $dok)) {
            return redirect()->route('peserta.dokumen.index')
                             ->with('error', 'Lengkapi semua dokumen wajib terlebih dahulu.');
        }

        $pendaftaran = Pendaftaran::create([
            'user_id'        => $user->id,
            'rekrutmen_id'   => $rekrutmen->id,
            'no_pendaftaran' => $this->generateNoPendaftaran($rekrutmen),
            'nama_lengkap'   => $profil->nama_lengkap,
            'nik'            => $profil->nik,
            'tempat_lahir'   => $profil->tempat_lahir,
            'tanggal_lahir'  => $profil->tanggal_lahir,
            'jenis_kelamin'  => $profil->jenis_kelamin,
            'no_hp'          => $profil->no_hp,
            'alamat_lengkap' => $profil->alamat_lengkap,
            'provinsi_nama'  => $profil->provinsi_nama  ?? null,
            'kabupaten_nama' => $profil->kabupaten_nama ?? null,
            'kecamatan_nama' => $profil->kecamatan_nama ?? null,
            'desa_nama'      => $profil->desa_nama      ?? null,
            'tinggi_badan'   => $profil->tinggi_badan,
            'berat_badan'    => $profil->berat_badan,
            'nama_sekolah'   => $profil->nama_sekolah,
            'jenjang'        => $profil->jenjang,
            'kelas'          => $profil->kelas,
            'kontak_dihubungi' => $profil->kontak_dihubungi ?? [],
            'nama_kontak'      => $profil->nama_kontak,
            'hubungan_kontak'  => $profil->hubungan_kontak,
            'hp_ortu'          => $profil->kontak_dihubungi[0]['telepon'] ?? $profil->hp_ortu,
            'nama_ayah'      => $profil->nama_ayah,
            'nama_ibu'       => $profil->nama_ibu,
            'nama_wali'      => $profil->nama_wali,
            'hubungan_ortu'  => $profil->hubungan_ortu,
            'nama_ortu'      => $profil->nama_ortu,
            'prestasi'       => $profil->prestasi,
            'status'         => 'menunggu',
        ]);

        $dokumenPeserta = DokumenPeserta::where('user_id', $user->id)->get();
        foreach ($dokumenPeserta as $d) {
            DokumenPendaftaran::create([
                'pendaftaran_id' => $pendaftaran->id,
                'jenis'          => $d->jenis,
                'path'           => $d->path,
                'nama_file'      => $d->nama_file,
            ]);
        }

        return redirect()->route('peserta.pendaftaran.show', $pendaftaran->id)
                         ->with('success', 'Pendaftaran berhasil! No. Daftar: ' . $pendaftaran->no_pendaftaran);
    }

    private function cekProfilLengkap(?ProfilPeserta $profil): bool
    {
        if (!$profil) return false;
        return !empty($profil->nama_lengkap)
            && !empty($profil->nik)
            && !empty($profil->jenis_kelamin)
            && !empty($profil->tempat_lahir)
            && !empty($profil->tanggal_lahir)
            && !empty($profil->alamat_lengkap)
            && !empty($profil->nama_sekolah)
            && !empty($profil->jenjang)
            && !empty($profil->kelas)
            && !empty($profil->tinggi_badan)
            && !empty($profil->berat_badan);
    }

    private function cekDokumen(int $userId): array
    {
        $uploaded = DokumenPeserta::where('user_id', $userId)->pluck('jenis')->toArray();
        return collect(DokumenPeserta::WAJIB)
            ->mapWithKeys(fn (string $jenis) => [$jenis => in_array($jenis, $uploaded, true)])
            ->all();
    }

    private function generateNoPendaftaran(Rekrutmen $rekrutmen): string
    {
        $tahun  = $rekrutmen->tahun ?? date('Y');
        $prefix = 'PSK-' . $tahun . '-';

        $last = Pendaftaran::where('rekrutmen_id', $rekrutmen->id)
            ->where('no_pendaftaran', 'like', $prefix . '%')
            ->orderByRaw('CAST(SUBSTRING(no_pendaftaran, ' . (strlen($prefix) + 1) . ') AS UNSIGNED) DESC')
            ->value('no_pendaftaran');

        $urutan = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

        do {
            $no     = $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
            $exists = Pendaftaran::where('no_pendaftaran', $no)->exists();
            if ($exists) $urutan++;
        } while ($exists);

        return $no;
    }
}