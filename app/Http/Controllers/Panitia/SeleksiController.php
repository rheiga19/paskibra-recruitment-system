<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Rekrutmen;
use App\Models\SeleksiHasil;
use App\Models\SeleksiTahap;
use Illuminate\Http\Request;

class SeleksiController extends Controller
{
    public function index(Request $request)
    {
        $rekrutmenAktif = Rekrutmen::where('is_aktif', true)->first();
        $rekrutmenId    = $request->get('rekrutmen_id', $rekrutmenAktif?->id);
        $rekrutmenList  = Rekrutmen::orderByDesc('tahun')->get();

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

        $tahapId = $tahapAktif?->id;

        $query = Pendaftaran::where('rekrutmen_id', $rekrutmenId)
            ->dapatDinilai()
            ->with(['hasilSeleksi' => fn($q) => $q->where('seleksi_tahap_id', $tahapId)])
            ->latest();

        if ($search = $request->search) {
            $query->where('nama_lengkap', 'like', "%{$search}%");
        }

        if ($jk = $request->jk) $query->where('jenis_kelamin', $jk);

        if ($tahapAktif) {
            if ($request->nilai === 'belum') {
                $query->whereDoesntHave('hasilSeleksi', fn($q) =>
                    $q->where('seleksi_tahap_id', $tahapAktif->id)->whereNotNull('nilai_total')
                );
            } elseif ($request->nilai === 'sudah') {
                $query->whereHas('hasilSeleksi', fn($q) =>
                    $q->where('seleksi_tahap_id', $tahapAktif->id)->whereNotNull('nilai_total')
                );
            }
        }

        $pendaftaran  = $query->paginate(15)->withQueryString();
        $totalPeserta = Pendaftaran::where('rekrutmen_id', $rekrutmenId)
            ->dapatDinilai()->count();
        $sudah        = $tahapAktif
            ? SeleksiHasil::where('seleksi_tahap_id', $tahapAktif->id)
                ->whereNotNull('nilai_total')
                ->whereHas('pendaftaran', fn($q) => $q->dapatDinilai())
                ->count()
            : 0;

        return view('panitia.seleksi.index', [
            'pendaftaran'   => $pendaftaran,
            'tahap'         => $tahapAktif,
            'tahapList'     => $tahapList,
            'rekrutmenList' => $rekrutmenList,
            'rekrutmenId'   => $rekrutmenId,
            'totalPeserta'  => $totalPeserta,
            'belumDinilai'  => $totalPeserta - $sudah,
            'sudahDinilai'  => $sudah,
            'lolosSeleksi'  => $tahapAktif
                ? SeleksiHasil::where('seleksi_tahap_id', $tahapAktif->id)
                    ->where('status', 'lolos')
                    ->whereHas('pendaftaran', fn($q) => $q->dapatDinilai())
                    ->count()
                : 0,
        ]);
    }

    public function input(Pendaftaran $pendaftaran, SeleksiTahap $tahap)
    {
        $this->ensureCanScore($pendaftaran, $tahap);

        $hasil = SeleksiHasil::firstOrNew([
            'pendaftaran_id'   => $pendaftaran->id,
            'seleksi_tahap_id' => $tahap->id,
        ]);

        return view('panitia.seleksi.input', compact('pendaftaran', 'tahap', 'hasil'));
    }

    public function simpan(Request $request, Pendaftaran $pendaftaran, SeleksiTahap $tahap)
    {
        $this->ensureCanScore($pendaftaran, $tahap);

        $komponen = $tahap->komponen_penilaian;
        $keys = array_column($komponen, 'key');
        $rules = [
            'nilai_komponen' => ['required', 'array:' . implode(',', $keys)],
            'catatan'         => ['nullable', 'string', 'max:500'],
        ];
        foreach ($keys as $key) {
            $rules["nilai_komponen.$key"] = ['required', 'in:A,B,C,D,E'];
        }
        $data = $request->validate($rules);

        $nilaiKomponen = $data['nilai_komponen'];
        $nilaiTotal = round(array_sum(array_map(
            fn($grade) => SeleksiHasil::GRADE_VALUES[$grade],
            $nilaiKomponen
        )) / count($nilaiKomponen), 2);
        $kkm    = $tahap->passing_grade ?? 70;
        $status = $nilaiTotal >= $kkm ? 'lolos' : 'tidak_lolos';

        SeleksiHasil::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id, 'seleksi_tahap_id' => $tahap->id],
            [
                'nilai_komponen' => $nilaiKomponen,
                'nilai_pancasila' => null,
                'nilai_tiu'       => null,
                'nilai_pbb'       => null,
                'nilai_fisik'     => null,
                'nilai_wawancara' => null,
                'nilai_total'     => $nilaiTotal,
                'status'          => $status,
                'catatan'         => $data['catatan'] ?? null,
                'dinilai_oleh'    => auth()->id(),
            ]
        );

        $pendaftaran->perbaruiKelulusanDariRataRata($pendaftaran->hitungNilaiAkhirSeleksi());
        $pendaftaran->rekrutmen?->sembunyikanHasilAkhir();

        return redirect()->route('panitia.seleksi.index', [
            'rekrutmen_id' => $pendaftaran->rekrutmen_id,
            'tahap_id'     => $tahap->id,
        ])->with('success', "Nilai {$pendaftaran->nama_lengkap} berhasil disimpan.");
    }

    private function ensureCanScore(Pendaftaran $pendaftaran, SeleksiTahap $tahap): void
    {
        abort_unless(
            $pendaftaran->status === 'diverifikasi' || $pendaftaran->nilai_akhir !== null,
            403,
            'Peserta harus lolos administrasi sebelum dinilai.'
        );
        abort_unless(
            (int) $tahap->rekrutmen_id === (int) $pendaftaran->rekrutmen_id
                && !$tahap->isTahapAdministrasi(),
            404
        );
    }
}