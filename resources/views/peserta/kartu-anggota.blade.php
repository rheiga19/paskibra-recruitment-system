<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kartu Calon Anggota Paskibra</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

@page {
    size: A3 landscape;
    margin: 0;
}

body {
    font-family: 'DejaVu Sans', Arial, sans-serif;
    width: 420mm;
    height: 297mm;
    overflow: hidden;
    background: #fff;
}

.card-wrap {
    width: 420mm;
    height: 297mm;
    display: flex;
    position: relative;
    background: #fff;
}

/* ── SISI KIRI ── */
.left {
    width: 45.25mm;
    height: 297mm;
    background: linear-gradient(160deg, #c0392b 0%, #922b21 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 5.66mm 2.83mm;
    position: relative;
    overflow: hidden;
}

.left::before {
    content: '';
    position: absolute;
    top: -21.2mm; left: -14.14mm;
    width: 49.5mm; height: 49.5mm;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
}
.left::after {
    content: '';
    position: absolute;
    bottom: -14.14mm; right: -18.4mm;
    width: 42.4mm; height: 42.4mm;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
}

.logo-wrap {
    width: 22.6mm;
    height: 22.6mm;
    margin-bottom: 4.24mm;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2.83mm;
}

.logo-wrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.org-name {
    color: #fff;
    font-size: 10.6pt;
    font-weight: bold;
    text-align: center;
    line-height: 1.4;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    margin-bottom: 1.4mm;
}

.org-sub {
    color: rgba(255,255,255,0.75);
    font-size: 8.5pt;
    text-align: center;
    line-height: 1.5;
}

.divider-left {
    width: 22.6mm;
    height: 1px;
    background: rgba(255,255,255,0.35);
    margin: 4.24mm 0;
}

.kartu-label {
    color: #fff;
    font-size: 8.5pt;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1.4px;
    font-weight: bold;
}

.tahun {
    color: rgba(255,255,255,0.8);
    font-size: 9.2pt;
    text-align: center;
    margin-top: 2.8mm;
}

/* ── SISI KANAN ── */
.right {
    flex: 1;
    height: 297mm;
    padding: 7.07mm 7.07mm 5.66mm;
    display: flex;
    flex-direction: column;
    position: relative;
    background: #fff;
}

.right::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2.12mm;
    background: linear-gradient(90deg, #c0392b, #e74c3c, #f39c12);
}

.right-header {
    margin-top: 4.24mm;
    margin-bottom: 4.24mm;
    border-bottom: 0.5px solid #e0e0e0;
    padding-bottom: 2.83mm;
}

.right-header .kartu-title {
    font-size: 15.6pt;
    font-weight: bold;
    color: #c0392b;
    text-transform: uppercase;
    letter-spacing: 0.7px;
}

.right-header .kartu-subtitle {
    font-size: 9.9pt;
    color: #666;
    margin-top: 1mm;
}

.body-wrap {
    display: flex;
    flex: 1;
    gap: 4.24mm;
}

.data-wrap { flex: 1; }

.no-peserta {
    background: #c0392b;
    color: #fff;
    font-size: 12pt;
    font-weight: bold;
    letter-spacing: 1.4px;
    padding: 1.7mm 4.24mm;
    border-radius: 1.4mm;
    display: inline-block;
    margin-bottom: 3.5mm;
}

.data-row {
    display: flex;
    margin-bottom: 2.5mm;
    align-items: flex-start;
}

.data-label {
    width: 36.8mm;
    font-size: 8.9pt;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.28px;
    padding-top: 0.42mm;
    flex-shrink: 0;
}

.data-sep {
    width: 4.24mm;
    font-size: 8.9pt;
    color: #aaa;
    flex-shrink: 0;
}

.data-value {
    font-size: 9.9pt;
    font-weight: bold;
    color: #222;
    line-height: 1.4;
}

.badge-status {
    display: inline-block;
    background: #27ae60;
    color: #fff;
    font-size: 8.5pt;
    font-weight: bold;
    padding: 1.1mm 2.83mm;
    border-radius: 1mm;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    margin-top: 2.83mm;
}

.fisik-wrap {
    display: flex;
    gap: 2.83mm;
    margin-top: 2.83mm;
}

.fisik-box {
    background: #f8f8f8;
    border: 0.5px solid #e0e0e0;
    border-radius: 1.4mm;
    padding: 1.4mm 2.83mm;
    text-align: center;
}

.fisik-val {
    font-size: 11.3pt;
    font-weight: bold;
    color: #c0392b;
}

.fisik-lab {
    font-size: 7.8pt;
    color: #999;
    text-transform: uppercase;
}

.foto-qr-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2.12mm;
    flex-shrink: 0;
}

.foto-box {
    width: 28mm;
    height: 42mm;
    border: 1px solid #ddd;
    overflow: hidden;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 1.4mm;
}

.foto-box img {
    display: block;
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
}

.foto-placeholder {
    font-size: 7.5pt;
    color: #bbb;
    text-align: center;
    line-height: 1.6;
}

.qr-box {
    width: 28.3mm;
    height: 28.3mm;
    border: 0.5px solid #ddd;
    padding: 1mm;
    border-radius: 1mm;
    background: #fff;
}

.qr-box img { width: 100%; height: 100%; }

.qr-label {
    font-size: 7.8pt;
    color: #aaa;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.footer {
    border-top: 0.5px solid #eee;
    padding-top: 2.12mm;
    margin-top: auto;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
}

.footer-note {
    font-size: 7.8pt;
    color: #aaa;
    font-style: italic;
    line-height: 1.6;
}

.ttd-wrap {
    text-align: center;
    min-width: 42.4mm;
}

.ttd-line {
    border-bottom: 1px solid #333;
    width: 35.4mm;
    margin: 0 auto 0.7mm;
    height: 7.07mm;
}

.ttd-nama {
    font-size: 7.8pt;
    font-weight: bold;
    color: #333;
}

.ttd-jabatan {
    font-size: 7pt;
    color: #888;
}
</style>
</head>
<body>

<div class="card-wrap">

    {{-- ── KIRI ── --}}
    <div class="left">
        <div class="logo-wrap">
            {{--
                FIX LOGO: DomPDF tidak bisa load gambar via URL atau public_path biasa.
                Harus pakai path absolut file:// atau embed base64.
                Gunakan base64 agar paling reliable di semua environment.
            --}}
            @php
                $logoPath = public_path('images/logo.png');
                $logoSrc  = '';
                if (file_exists($logoPath)) {
                    $logoData = base64_encode(file_get_contents($logoPath));
                    $logoMime = mime_content_type($logoPath);
                    $logoSrc  = 'data:' . $logoMime . ';base64,' . $logoData;
                }
            @endphp
            @if($logoSrc)
                <img src="{{ $logoSrc }}" alt="Logo">
            @else
                {{-- Fallback: teks jika logo tidak ditemukan --}}
                <div style="color:#fff;font-size:7pt;text-align:center;font-weight:bold;">PASKIBRA</div>
            @endif
        </div>
        <div class="org-name">PASKIBRA<br>KECAMATAN</div>
        <div class="org-sub">{{ config('app.nama_kecamatan', 'Compreng') }}<br>Kabupaten Subang</div>
        <div class="divider-left"></div>
        <div class="kartu-label">Kartu<br>Peserta</div>
        <div class="tahun">{{ $pendaftaran->rekrutmen->tahun ?? date('Y') }}</div>
    </div>

    {{-- ── KANAN ── --}}
    <div class="right">

        <div class="right-header">
            <div class="kartu-title">Kartu Calon Anggota</div>
            <div class="kartu-subtitle">
                Paskibra Kecamatan {{ config('app.nama_kecamatan', 'Compreng') }} &mdash;
                Seleksi Tahun {{ $pendaftaran->rekrutmen->tahun ?? date('Y') }}
            </div>
        </div>

        <div class="body-wrap">

            <div class="data-wrap">
                <div class="no-peserta">{{ $pendaftaran->no_pendaftaran }}</div>

                <div class="data-row">
                    <div class="data-label">Nama Lengkap</div>
                    <div class="data-sep">:</div>
                    <div class="data-value">{{ strtoupper($pendaftaran->nama_lengkap) }}</div>
                </div>

                <div class="data-row">
                    <div class="data-label">Tempat, Tgl Lahir</div>
                    <div class="data-sep">:</div>
                    <div class="data-value">
                        {{ strtoupper($pendaftaran->tempat_lahir) }},
                        {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d F Y') }}
                    </div>
                </div>

                <div class="data-row">
                    <div class="data-label">Jenis Kelamin</div>
                    <div class="data-sep">:</div>
                    <div class="data-value">
                        {{ $pendaftaran->jenis_kelamin === 'L' ? 'LAKI-LAKI' : 'PEREMPUAN' }}
                    </div>
                </div>

                <div class="data-row">
                    <div class="data-label">Asal Sekolah</div>
                    <div class="data-sep">:</div>
                    <div class="data-value">{{ strtoupper($pendaftaran->nama_sekolah) }}</div>
                </div>

                <div class="data-row">
                    <div class="data-label">Kelas</div>
                    <div class="data-sep">:</div>
                    <div class="data-value">{{ $pendaftaran->kelas }}</div>
                </div>

                <div class="data-row">
                    <div class="data-label">Alamat</div>
                    <div class="data-sep">:</div>
                    <div class="data-value" style="font-size:8.5pt;">
                        {{ $pendaftaran->alamat_lengkap }}
                    </div>
                </div>

                <div class="fisik-wrap">
                    <div class="fisik-box">
                        <div class="fisik-val">{{ $pendaftaran->tinggi_badan }} cm</div>
                        <div class="fisik-lab">Tinggi</div>
                    </div>
                    <div class="fisik-box">
                        <div class="fisik-val">{{ $pendaftaran->berat_badan }} kg</div>
                        <div class="fisik-lab">Berat</div>
                    </div>
                    @if($pendaftaran->golongan_darah)
                    <div class="fisik-box">
                        <div class="fisik-val">{{ $pendaftaran->golongan_darah }}</div>
                        <div class="fisik-lab">Gol. Darah</div>
                    </div>
                    @endif
                </div>

                <div class="badge-status">&#10003; Peserta Lulus Seleksi</div>
            </div>

            {{-- Foto & QR --}}
            <div class="foto-qr-wrap">
                <div class="foto-box">
                    @php
                        $fotoDok  = $pendaftaran->dokumen->firstWhere('jenis', 'foto_4x6');
                        $fotoSrc  = $fotoDok?->foto_kartu_data_uri;
                    @endphp
                    @if($fotoSrc)
                        <img src="{{ $fotoSrc }}" alt="Foto">
                    @else
                        <div class="foto-placeholder">Pas Foto<br>4 × 6</div>
                    @endif
                </div>

                @php
                    $qrData = 'PSK-' . $pendaftaran->no_pendaftaran . '|' . $pendaftaran->nama_lengkap;
                    $qrUrl  = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($qrData);
                @endphp
                <div class="qr-box">
                    <img src="{{ $qrUrl }}" alt="QR">
                </div>
                <div class="qr-label">Scan untuk absensi</div>
            </div>

        </div>

        <div class="footer">
            <div class="footer-note">
                * Kartu ini wajib dibawa saat latihan berlangsung.<br>
                * Tunjukkan kartu kepada panitia untuk pencatatan kehadiran.
            </div>
            <div class="ttd-wrap">
                <div class="ttd-line"></div>
                <div class="ttd-nama">Ketua Panitia</div>
                <div class="ttd-jabatan">Paskibra Kec. {{ config('app.nama_kecamatan', 'Compreng') }}</div>
            </div>
        </div>

    </div>
</div>

</body>
</html>