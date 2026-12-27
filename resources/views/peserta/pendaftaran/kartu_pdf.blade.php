<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kartu Peserta Rekrutmen Paskibra</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

@page { size: 6in 4in; margin: 0; }

body {
    font-family: 'Times New Roman', Times, serif;
    width: 152.4mm;
    min-height: 101.6mm;
    padding: 6mm 8mm;
    position: relative;
}

/* HEADER */
.header { width: 100%; border-bottom: 1px solid #000; margin-bottom: 6px; }
.header td { vertical-align: middle; padding-bottom: 6px; }
.header img { width: 12mm; height: 12mm; }
.title { font-size: 11pt; font-weight: bold; }
.subtitle { font-size: 8pt; font-weight: bold; }

/* DATA */
.data td { font-size: 7.5pt; padding: 2px 0; }
.label { width: 30mm; text-transform: uppercase; font-size: 7pt; }
.sep { width: 4mm; }
.value { font-weight: bold; text-transform: uppercase; font-size: 7.5pt; }

/* FOTO */
.foto-box {
    width: 30mm;
    height: 40mm;
    border: 1px solid #000;
    text-align: center;
    vertical-align: middle;
}
.foto-box img { max-width: 30mm; max-height: 40mm; width: auto; height: auto; }
.foto-box span { font-size: 7pt; line-height: 1.5; display: inline-block; }

/* FOOTER — fixed di bawah */
.footer {
    position: fixed;
    bottom: 5mm;
    left: 8mm;
    right: 8mm;
    font-size: 6pt;
    font-style: italic;
    color: #555;
    border-top: 1px solid #ccc;
    padding-top: 5px;
}
</style>
</head>
<body>

<!-- HEADER -->
<table class="header" width="100%">
<tr>
    <td width="20mm">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
    </td>
    <td>
        <div class="title">Kartu Peserta Rekrutmen Paskibra</div>
        <div class="subtitle">
            Kecamatan {{ config('app.nama_kecamatan', 'Compreng') }} — Tahun {{ config('app.tahun', date('Y')) }}
        </div>
    </td>
</tr>
</table>

<!-- BODY -->
<table width="100%">
<tr>

    <td width="70%" valign="top">
        <table class="data">
            <tr>
                <td class="label">No. Peserta</td>
                <td class="sep">:</td>
                <td class="value">{{ $pendaftaran->no_pendaftaran }}</td>
            </tr>
            <tr>
                <td class="label">Nama</td>
                <td class="sep">:</td>
                <td class="value">{{ $pendaftaran->nama_lengkap }}</td>
            </tr>
            <tr>
                <td class="label">Tempat Lahir</td>
                <td class="sep">:</td>
                <td class="value">{{ $pendaftaran->tempat_lahir }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Lahir</td>
                <td class="sep">:</td>
                <td class="value">
                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d F Y') }}
                </td>
            </tr>
            <tr>
                <td class="label">Asal Sekolah</td>
                <td class="sep">:</td>
                <td class="value">{{ $pendaftaran->nama_sekolah }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td class="sep">:</td>
                <td class="value">{{ $pendaftaran->alamat_lengkap }}</td>
            </tr>
        </table>
    </td>

    <td width="30%" align="center" valign="top">
        <table>
            <tr>
                <td class="foto-box">
                    @php
                        $fotoDok = $pendaftaran->dokumen->firstWhere('jenis', 'foto_4x6');
                        $fotoSrc = $fotoDok?->foto_kartu_3x4_data_uri;
                    @endphp
                    @if($fotoSrc)
                        <img src="{{ $fotoSrc }}" alt="Pas foto peserta">
                    @else
                        <span>Pas Foto<br>Ukuran 3×4<br>Belum tersedia</span>
                    @endif
                </td>
            </tr>
        </table>
    </td>

</tr>
</table>

<!-- FOOTER fixed di margin bawah -->
<div class="footer">
    * Kartu ini wajib dibawa saat seleksi berlangsung.
</div>

</body>
</html>