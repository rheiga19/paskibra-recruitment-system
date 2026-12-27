<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\ProfilPeserta;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        $profil = ProfilPeserta::firstOrNew(['user_id' => auth()->id()]);
        return view('peserta.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'   => ['required', 'string', 'max:100'],
            'nik'            => ['required', 'digits:16'],
            'jenis_kelamin'  => ['required', 'in:L,P'],
            'tempat_lahir'   => ['required', 'string', 'max:60'],
            'tanggal_lahir'  => ['required', 'date', 'before:today'],
            'no_hp'          => ['required', 'string', 'max:15'],
            'alamat_lengkap' => ['required', 'string', 'max:300'],
            'nama_sekolah'   => ['required', 'string', 'max:100'],
            'jenjang'        => ['required', 'in:SMA,MA,SMK'],
            'kelas'          => ['required', 'in:VII,VIII,IX,X,XI,XII'],
            'tinggi_badan'   => ['required', 'integer', 'min:100', 'max:250'],
            'berat_badan'    => ['required', 'integer', 'min:20',  'max:200'],
            'golongan_darah' => ['nullable', 'in:A,B,AB,O'],
            'kontak_dihubungi' => ['nullable', 'array', 'max:4'],
            'kontak_dihubungi.*' => ['array'],
            'kontak_dihubungi.*.nama' => ['nullable', 'string', 'max:100'],
            'kontak_dihubungi.*.hubungan' => ['nullable', 'in:Ayah,Ibu,Wali,Kakak'],
            'kontak_dihubungi.*.telepon' => ['nullable', 'string', 'max:15'],
            'prestasi'       => ['nullable', 'string', 'max:500'],
        ]);

        $kontak = collect($validated['kontak_dihubungi'] ?? [])
            ->map(function (array $item) {
                return [
                    'nama' => filled($item['nama'] ?? null) ? trim($item['nama']) : null,
                    'hubungan' => filled($item['hubungan'] ?? null) ? $item['hubungan'] : null,
                    'telepon' => filled($item['telepon'] ?? null) ? trim($item['telepon']) : null,
                ];
            })
            ->filter(fn (array $item) => $item['nama'] || $item['hubungan'] || $item['telepon'])
            ->values()
            ->all();

        $data = collect($validated)->only([
            'nama_lengkap', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
            'no_hp', 'alamat_lengkap', 'nama_sekolah', 'jenjang', 'kelas',
            'tinggi_badan', 'berat_badan', 'golongan_darah',
            'prestasi',
        ])->all();
        $data['kontak_dihubungi'] = $kontak;
        $data['hp_ortu'] = $kontak[0]['telepon'] ?? null;

        ProfilPeserta::updateOrCreate(
            ['user_id' => auth()->id()],
            $data
        );

        return redirect()->route('peserta.profil.edit')
                         ->with('success', 'Biodata berhasil disimpan.');
    }
}