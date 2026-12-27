@extends('layouts.app')
@section('title', 'Hasil Akhir Seleksi')

@push('css')
<style>
.ha-card {
    border: none; border-radius: 14px;
    box-shadow: 0 2px 16px rgba(0,0,0,.07); overflow: hidden;
}
.ha-card-head {
    padding: 14px 20px; background: #fff;
    border-bottom: 1px solid #f0f0f0;
    display: flex; align-items: center;
    justify-content: space-between; flex-wrap: wrap; gap: 10px;
}
.ha-card-head h5 { margin: 0; font-size: 14px; font-weight: 700; color: #333; }

/* Tabel */
.ha-table th {
    font-size: 11px; color: #bbb; letter-spacing: 1px; text-transform: uppercase;
    font-weight: 600; padding: 10px 14px; background: #fafbfc;
    border-bottom: 1px solid #f0f0f0 !important;
}
.ha-table td { padding: 12px 14px; vertical-align: middle; border-color: #f5f5f5 !important; }
.ha-table tr.lulus-row td { background: #f0fdf8; }
.ha-table tr:hover td { background: #fafbff; }
.ha-table tr.lulus-row:hover td { background: #e8f9f0; }

/* Rank badge */
.rank-badge {
    width: 32px; height: 32px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 13px; color: #fff;
}
.rank-1 { background: linear-gradient(135deg, #f7c948, #e8a000); }
.rank-2 { background: linear-gradient(135deg, #b0c4de, #8899aa); }
.rank-3 { background: linear-gradient(135deg, #cd7f32, #a05c1a); }
.rank-n { background: #e0e0e0; color: #888; }

/* Nilai chip */
.nilai-chip {
    display: inline-block; padding: 2px 10px; border-radius: 100px;
    font-size: 11px; font-weight: 700; margin: 1px;
}
.nilai-chip.lolos { background: #e8faf3; color: #1cc88a; }
.nilai-chip.gagal  { background: #fde8e8; color: #e74a3b; }

/* Avatar */
.av { width: 34px; height: 34px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 12px; color: #fff; flex-shrink: 0; }

/* Summary strip */
.summary-strip {
    display: flex; gap: 16px; flex-wrap: wrap;
    padding: 14px 20px; background: #fafbfc; border-bottom: 1px solid #f0f0f0;
}
.summary-item { text-align: center; }
.summary-item .val { font-size: 20px; font-weight: 800; }
.summary-item .lbl { font-size: 11px; color: #aaa; letter-spacing: 1px; text-transform: uppercase; }
</style>
@endpush

@section('content')

<div class="section-header">
    <h1>Hasil Akhir Seleksi</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.seleksi.index') }}">Seleksi</a></div>
        <div class="breadcrumb-item active">Hasil Akhir</div>
    </div>
</div>

{{-- Filter Rekrutmen --}}
<div class="card ha-card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="d-flex align-items-center gap-3 flex-wrap">
            <i class="fas fa-bullhorn text-danger"></i>
            <label class="mb-0 font-weight-bold text-muted" style="font-size:13px;">Rekrutmen:</label>
            <select name="rekrutmen_id" class="form-control form-control-sm" style="min-width:220px"
                    onchange="this.form.submit()">
                @foreach($rekrutmenList as $r)
                <option value="{{ $r->id }}" {{ $rekrutmenId == $r->id ? 'selected':'' }}>
                    {{ $r->nama }}
                </option>
                @endforeach
            </select>
        </form>
    </div>
</div>

@if($rekrutmen)
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger">
    @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

@php
    $jumlahLulus = $nilaiAkhirLengkap
        ->filter(fn ($hasil) => (float) $hasil->nilai_akhir >= \App\Models\SeleksiHasil::NILAI_KKM_AKHIR)
        ->count();
    $jumlahTidakLulus = $nilaiAkhirLengkap->count() - $jumlahLulus;
    $rataRata = $nilaiAkhirLengkap->avg('nilai_akhir');
@endphp

<div class="card ha-card">
    {{-- Header --}}
    <div class="ha-card-head">
        <h5>
            <i class="fas fa-trophy mr-2" style="color:#cc0000"></i>
            {{ $rekrutmen->nama }} — Hasil Akhir Berdasarkan Rata-rata
        </h5>
        <div class="d-flex align-items-center flex-wrap" style="gap:10px;">
            @if($rekrutmen->is_hasil_akhir_diumumkan)
                <span class="badge badge-success">
                    Diumumkan{{ $rekrutmen->tanggal_pengumuman_hasil_akhir ? ' · ' . $rekrutmen->tanggal_pengumuman_hasil_akhir->format('d M Y H:i') : '' }}
                </span>
            @elseif($jumlahPesertaBelumLengkap > 0)
                <span class="badge badge-warning">
                    {{ $jumlahPesertaBelumLengkap }} peserta belum lengkap nilainya
                </span>
            @endif
            <form action="{{ route('admin.seleksi.toggle-pengumuman-hasil-akhir', $rekrutmen) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="btn btn-{{ $rekrutmen->is_hasil_akhir_diumumkan ? 'outline-danger' : 'success' }}"
                        {{ !$rekrutmen->is_hasil_akhir_diumumkan && ($jumlahTahapPenilaian === 0 || $jumlahPesertaBelumLengkap > 0) ? 'disabled' : '' }}
                        onclick="return confirm('{{ $rekrutmen->is_hasil_akhir_diumumkan ? 'Sembunyikan nilai rata-rata dan hasil kelulusan dari peserta?' : 'Umumkan nilai rata-rata dan hasil kelulusan kepada peserta?' }}')">
                    <i class="fas fa-{{ $rekrutmen->is_hasil_akhir_diumumkan ? 'eye-slash' : 'bullhorn' }} mr-1"></i>
                    {{ $rekrutmen->is_hasil_akhir_diumumkan ? 'Sembunyikan Pengumuman' : 'Umumkan ke Peserta' }}
                </button>
            </form>
        </div>
    </div>

        {{-- Summary --}}
        <div class="summary-strip">
            <div class="summary-item">
                <div class="val" style="color:#333;">{{ $peserta->total() }}</div>
                <div class="lbl">Total Peserta</div>
            </div>
            <div class="summary-item">
                <div class="val" style="color:#1cc88a;">{{ $jumlahLulus }}</div>
                <div class="lbl">Lulus Final</div>
            </div>
            <div class="summary-item">
                <div class="val" style="color:#e74a3b;">{{ $jumlahTidakLulus }}</div>
                <div class="lbl">Tidak Lulus</div>
            </div>
            <div class="summary-item">
                <div class="val" style="color:#667eea;">{{ $rataRata ? number_format($rataRata, 1) : '—' }}</div>
                <div class="lbl">Rata-rata Nilai</div>
            </div>
            <div class="summary-item">
                <div class="val" style="color:#999;">{{ $jumlahPesertaBelumLengkap }}</div>
                <div class="lbl">Nilai Belum Lengkap</div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table ha-table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Peserta</th>
                        <th>JK</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th>Nilai per Tahap</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peserta as $i => $p)
                    @php
                        $rank    = $peserta->firstItem() + $i;
                        $rankCls = $rank <= 3 ? "rank-{$rank}" : 'rank-n';
                        $avColors = ['#667eea','#f5576c','#1cc88a','#f6c23e','#36b9cc','#cc0000'];
                        $avBg = $avColors[ord(strtoupper($p->nama_lengkap[0])) % count($avColors)];
                        $nilaiAkhir = $nilaiAkhirLengkap->firstWhere('pendaftaran_id', $p->id)?->nilai_akhir;
                        $lulusFinal = $nilaiAkhir !== null
                            && (float) $nilaiAkhir >= \App\Models\SeleksiHasil::NILAI_KKM_AKHIR;
                    @endphp
                    <tr class="{{ $lulusFinal ? 'lulus-row' : '' }}">
                        <td>
                            <div class="rank-badge {{ $rankCls }}">{{ $rank }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center" style="gap:10px;">
                                <div class="av" style="background:{{ $avBg }}">
                                    {{ strtoupper(substr($p->nama_lengkap,0,1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:13px;">{{ $p->nama_lengkap }}</div>
                                    <div style="font-size:11px;color:#bbb;">{{ $p->no_pendaftaran }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:12px;font-weight:600;color:{{ $p->jenis_kelamin==='L'?'#667eea':'#f5576c' }}">
                            {{ $p->jenis_kelamin === 'L' ? '♂ Putra' : '♀ Putri' }}
                        </td>
                        <td class="text-center">
                            @if($nilaiAkhir !== null)
                                <div style="font-size:20px;font-weight:800;color:{{ $lulusFinal?'#1cc88a':'#e74a3b' }}">
                                    {{ number_format($nilaiAkhir, 1) }}
                                </div>
                            @else
                                <span class="text-muted">{{ $p->hasilSeleksi->count() }}/{{ $jumlahTahapPenilaian }} tahap</span>
                            @endif
                        </td>
                        <td>
                            @forelse($p->hasilSeleksi as $h)
                                <span class="nilai-chip {{ $h->status==='lolos'?'lolos':'gagal' }}">
                                    {{ $h->tahap->nama ?? 'Tahap' }}: {{ $h->nilai_total_huruf }}
                                    <small>({{ number_format($h->nilai_total, 0) }})</small>
                                </span>
                            @empty
                                <span style="color:#ddd;font-size:12px;">Belum ada nilai</span>
                            @endforelse
                        </td>
                        <td class="text-center">
                            @if($nilaiAkhir === null)
                                <span class="badge badge-secondary badge-pill px-3">Menunggu Nilai Lengkap</span>
                            @elseif($lulusFinal)
                                <span class="badge badge-success badge-pill px-3">
                                    <i class="fas fa-star mr-1"></i> Lulus Final
                                </span>
                            @else
                                <span class="badge badge-danger badge-pill px-3">Tidak Lulus (Rata-rata &lt; {{ \App\Models\SeleksiHasil::NILAI_KKM_AKHIR }})</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color:#ccc;">
                            <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                            Belum ada data peserta
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($peserta->hasPages())
        <div class="card-footer">{{ $peserta->links() }}</div>
        @endif
    </div>
@endif

@endsection