<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Rekrutmen;
use App\Models\SeleksiHasil;
use App\Models\SeleksiTahap;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeleksiController extends Controller
{
    // ── Index ─────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $rekrutmenAktif = Rekrutmen::where('is_aktif', true)->first();
        $rekrutmenId    = $request->get('rekrutmen_id', $rekrutmenAktif?->id);
        $rekrutmen      = Rekrutmen::orderByDesc('tahun')->get();
        $tahapList = SeleksiTahap::where('rekrutmen_id', $rekrutmenId)
            ->tahapPenilaian()
            ->withCount(['hasilSeleksi as jumlah_dinilai' => fn($q) => $q
                ->whereNotNull('nilai_total')
                ->whereHas('pendaftaran', fn($p) => $p->dapatDinilai()),
            ])
            ->orderBy('urutan')
            ->get();
        $tahapAktif = $request->filled('tahap_id')
            ? $tahapList->firstWhere('id', (int) $request->tahap_id)
            : $tahapList->first();
        $tahapAktif ??= $tahapList->first();

        $jumlahPeserta = Pendaftaran::where('rekrutmen_id', $rekrutmenId)
            ->dapatDinilai()
            ->count();
        $peserta = collect();
        if ($tahapAktif) {
            $peserta = Pendaftaran::with([
                    'hasilSeleksi' => fn($q) => $q->where('seleksi_tahap_id', $tahapAktif->id)
                ])
                ->where('rekrutmen_id', $rekrutmenId)
                ->dapatDinilai()
                ->orderBy('nama_lengkap')
                ->paginate(20)
                ->withQueryString();
        }

        return view('admin.seleksi.index', compact(
            'rekrutmen', 'rekrutmenId', 'tahapList', 'tahapAktif', 'peserta',
            'jumlahPeserta'
        ));
    }

    // ── Input Nilai ───────────────────────────────────────────────────
    public function inputNilai(Request $request, Pendaftaran $pendaftaran, SeleksiTahap $seleksiTahap)
    {
        $this->ensureCanScore($pendaftaran, $seleksiTahap);

        $hasil = SeleksiHasil::firstOrNew([
            'pendaftaran_id'   => $pendaftaran->id,
            'seleksi_tahap_id' => $seleksiTahap->id,
        ]);

        return view('admin.seleksi.input-nilai', compact('pendaftaran', 'hasil'))
            ->with('tahap', $seleksiTahap);
    }

    // ── Simpan Nilai ──────────────────────────────────────────────────
    public function simpanNilai(Request $request, Pendaftaran $pendaftaran, SeleksiTahap $seleksiTahap)
    {
        $this->ensureCanScore($pendaftaran, $seleksiTahap);

        $komponen = $seleksiTahap->komponen_penilaian;
        $keys = array_column($komponen, 'key');
        $rules = [
            'nilai_komponen' => ['required', 'array:' . implode(',', $keys)],
            'catatan' => 'nullable|string|max:1000',
        ];
        foreach ($keys as $key) {
            $rules["nilai_komponen.$key"] = 'required|in:A,B,C,D,E';
        }

        $data = $request->validate($rules);
        $nilaiKomponen = $data['nilai_komponen'];
        $nilai = round(array_sum(array_map(
            fn($grade) => SeleksiHasil::GRADE_VALUES[$grade],
            $nilaiKomponen
        )) / count($nilaiKomponen), 2);
        $hasilData = [
            'nilai_komponen' => $nilaiKomponen,
            'nilai_pancasila' => null,
            'nilai_tiu' => null,
            'nilai_pbb' => null,
            'nilai_fisik' => null,
            'nilai_wawancara' => null,
            'nilai_total' => $nilai,
            'catatan' => $data['catatan'] ?? null,
            'dinilai_oleh' => auth()->id(),
            'status' => $nilai >= ($seleksiTahap->passing_grade ?? 70)
                ? 'lolos' : 'tidak_lolos',
        ];

        SeleksiHasil::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id, 'seleksi_tahap_id' => $seleksiTahap->id],
            $hasilData
        );

        $pendaftaran->perbaruiKelulusanDariRataRata($pendaftaran->hitungNilaiAkhirSeleksi());
        $pendaftaran->rekrutmen?->sembunyikanHasilAkhir();

        return redirect()->route('admin.seleksi.index', [
            'rekrutmen_id' => $pendaftaran->rekrutmen_id,
            'tahap_id'     => $seleksiTahap->id,
        ])->with('success', "Nilai {$pendaftaran->nama_lengkap} berhasil disimpan.");
    }

    // ── Hasil Akhir ───────────────────────────────────────────────────
    public function hasilAkhir(Request $request)
    {
        $rekrutmenId = $request->get('rekrutmen_id', Rekrutmen::where('is_aktif', true)->value('id'));
        $rekrutmen   = Rekrutmen::find($rekrutmenId);

        $tahapIds = SeleksiTahap::where('rekrutmen_id', $rekrutmenId)->tahapPenilaian()->pluck('id');
        $jumlahTahapPenilaian = $tahapIds->count();
        $jumlahPesertaBelumLengkap = Pendaftaran::where('rekrutmen_id', $rekrutmenId)
            ->dapatDinilai()
            ->whereNull('nilai_akhir')
            ->count();
        $peserta = Pendaftaran::with([
            'hasilSeleksi' => fn($q) => $q
                ->whereIn('seleksi_tahap_id', $tahapIds)
                ->whereNotNull('nilai_total'),
            'hasilSeleksi.tahap',
        ])
            ->where('rekrutmen_id', $rekrutmenId)
            ->orderByDesc('nilai_akhir')
            ->paginate(25)
            ->withQueryString();

        $rekrutmenList = Rekrutmen::orderByDesc('tahun')->get();
        $nilaiAkhirLengkap = $jumlahTahapPenilaian > 0
            ? SeleksiHasil::whereIn('seleksi_tahap_id', $tahapIds)
                ->whereNotNull('nilai_total')
                ->selectRaw('pendaftaran_id, ROUND(AVG(nilai_total), 2) as nilai_akhir')
                ->groupBy('pendaftaran_id')
                ->havingRaw('COUNT(DISTINCT seleksi_tahap_id) = ?', [$jumlahTahapPenilaian])
                ->get()
            : collect();

        return view('admin.seleksi.hasil-akhir', compact(
            'peserta', 'rekrutmen', 'rekrutmenList', 'rekrutmenId',
            'jumlahTahapPenilaian', 'nilaiAkhirLengkap',
            'jumlahPesertaBelumLengkap'
        ));
    }

    public function togglePengumumanHasilAkhir(Rekrutmen $rekrutmen)
    {
        if (!$rekrutmen->is_hasil_akhir_diumumkan) {
            if (!$rekrutmen->seleksiTahap()->tahapPenilaian()->exists()) {
                return back()->withErrors([
                    'pengumuman' => 'Belum ada tahap penilaian untuk diumumkan.',
                ]);
            }

            if (Pendaftaran::where('rekrutmen_id', $rekrutmen->id)
                ->dapatDinilai()
                ->whereNull('nilai_akhir')
                ->exists()) {
                return back()->withErrors([
                    'pengumuman' => 'Lengkapi nilai semua peserta yang sudah diverifikasi sebelum mengumumkan hasil akhir.',
                ]);
            }
        }

        $diumumkan = !$rekrutmen->is_hasil_akhir_diumumkan;
        $rekrutmen->update([
            'is_hasil_akhir_diumumkan' => $diumumkan,
            'tanggal_pengumuman_hasil_akhir' => $diumumkan ? now() : null,
        ]);

        return back()->with(
            'success',
            $diumumkan
                ? 'Nilai rata-rata dan hasil kelulusan akhir sudah diumumkan kepada peserta.'
                : 'Pengumuman hasil akhir disembunyikan dari peserta.'
        );
    }

    // ── Tambah Tahap ──────────────────────────────────────────────────
    public function storeTahap(Request $request, Rekrutmen $rekrutmen)
    {
        $data = $request->validate([
            'nama' => [
                'required',
                Rule::in(SeleksiTahap::NAMA_TAHAP_PENILAIAN),
                Rule::unique('seleksi_tahap', 'nama')
                    ->where(fn ($query) => $query->where('rekrutmen_id', $rekrutmen->id)),
            ],
        ]);

        $data['urutan'] = (int) $rekrutmen->seleksiTahap()->max('urutan') + 1;
        $data['passing_grade'] = 70;
        $data['komponen_nilai'] = SeleksiTahap::komponenUntukNama($data['nama']);
        $tahap = $rekrutmen->seleksiTahap()->create($data);
        $rekrutmen->sembunyikanHasilAkhir();

        Pendaftaran::where('rekrutmen_id', $rekrutmen->id)
            ->where(function ($query) {
                $query->whereNotNull('nilai_akhir')
                    ->orWhere('is_lulus_final', true)
                    ->orWhere('status', 'lulus');
            })
            ->update([
                'nilai_akhir' => null,
                'is_lulus_final' => false,
                'status' => 'diverifikasi',
                'tanggal_lulus_final' => null,
            ]);
        Pendaftaran::where('rekrutmen_id', $rekrutmen->id)->update(['nilai_akhir' => null]);

        return redirect()->route('admin.seleksi.index', [
            'rekrutmen_id' => $rekrutmen->id,
            'tahap_id' => $tahap->id,
        ])->with('success', 'Tahap seleksi berhasil ditambahkan.');
    }

    private function ensureCanScore(Pendaftaran $pendaftaran, SeleksiTahap $seleksiTahap): void
    {
        abort_unless(
            $pendaftaran->status === 'diverifikasi' || $pendaftaran->nilai_akhir !== null,
            403,
            'Peserta harus lolos administrasi sebelum dinilai.'
        );
        abort_unless(
            (int) $seleksiTahap->rekrutmen_id === (int) $pendaftaran->rekrutmen_id
                && !$seleksiTahap->isTahapAdministrasi(),
            404
        );
    }

    // ── Hapus Tahap ───────────────────────────────────────────────────
    public function destroyTahap(SeleksiTahap $seleksiTahap)
    {
        $rekrutmenId = $seleksiTahap->rekrutmen_id;
        $seleksiTahap->rekrutmen?->sembunyikanHasilAkhir();
        $seleksiTahap->hasilSeleksi()->delete();
        $seleksiTahap->delete();
        Pendaftaran::perbaruiNilaiAkhirUntukRekrutmen($rekrutmenId);

        return back()->with('success', 'Tahap seleksi berhasil dihapus.');
    }

    // ── Toggle Pengumuman ─────────────────────────────────────────────
    public function togglePengumuman(SeleksiTahap $seleksiTahap)
    {
        $seleksiTahap->update([
            'is_diumumkan'       => !$seleksiTahap->is_diumumkan,
            'tanggal_pengumuman' => !$seleksiTahap->is_diumumkan ? now() : null,
        ]);

        $pesan = $seleksiTahap->is_diumumkan
            ? 'Hasil tahap berhasil diumumkan.'
            : 'Pengumuman berhasil disembunyikan.';

        return back()->with('success', $pesan);
    }
}