<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pengumuman Kelulusan — {{ config('app.name') }}</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
  <script>
    if (window.matchMedia('(prefers-color-scheme: light)').matches) {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
  <style>
    .pg-hero {
      background: var(--bg);
      border-bottom: 1px solid var(--card-border);
      padding: 128px max(24px, calc((100% - 1000px) / 2)) 48px;
    }
    [data-theme="light"] .pg-hero { background:#fafafa; }
    .pg-label {
      display:flex; align-items:center; gap:10px;
      color:var(--merah); font-size:11px; font-weight:700;
      letter-spacing:2px; text-transform:uppercase; margin-bottom:14px;
    }
    .pg-label::before { content:''; width:28px; height:2px; background:var(--merah); }
    .pg-hero h1 {
      font-family:'Bebas Neue',sans-serif;
      font-size:clamp(3rem,7vw,5.25rem); line-height:.95;
      letter-spacing:1px; color:var(--teks-utama,#fff); margin-bottom:16px;
    }
    [data-theme="light"] .pg-hero h1 { color:#111; }
    .pg-hero p { color:var(--teks-redup,#888); font-size:15px; max-width:520px; line-height:1.7; }
    .pg-meta {
      display:flex; align-items:center; gap:10px; margin-top:20px;
      color:var(--teks-redup,#888); font-size:13px;
    }
    .pg-meta strong { color:var(--teks-utama,#fff); }
    [data-theme="light"] .pg-meta strong { color:#111; }
    .pg-meta::before { content:''; width:6px; height:6px; border-radius:50%; background:#1cc88a; }

    .pg-wrap { max-width: 1000px; margin: 0 auto; padding: 44px 24px 72px; }

    /* ── Belum diumumkan ── */
    .pg-tunggu {
      padding: 38px;
      background: var(--abu, #1a1a1a);
      border: 1px solid var(--card-border, rgba(255,255,255,.07));
      border-radius: 14px; border-left:3px solid var(--merah);
    }
    [data-theme="light"] .pg-tunggu { background: #fff; border-color: #e5e7eb; box-shadow: 0 2px 16px rgba(0,0,0,.06); }
    .pg-tunggu h2 { font-family:'Bebas Neue',sans-serif; font-size:1.75rem; letter-spacing:.5px; margin-bottom:8px; color:var(--teks-utama,#fff); }
    [data-theme="light"] .pg-tunggu h2 { color: #111; }
    .pg-tunggu p { color:var(--teks-redup,#888); font-size:14px; max-width:560px; line-height:1.7; }
    .pg-tunggu .pg-status { display:inline-block; margin-bottom:12px; color:var(--merah); font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; }
    .pg-tunggu-title { display:flex; align-items:center; gap:10px; }
    .pg-tunggu-title svg { width:22px; height:22px; color:var(--merah); flex-shrink:0; }

    /* ── Pesan admin ── */
    .pg-pesan {
      background: rgba(28,200,138,.07); border: 1px solid rgba(28,200,138,.22);
      border-radius: 12px; padding: 18px 20px; margin-bottom: 24px;
      display:flex; align-items:flex-start; gap:12px;
    }
    .pg-pesan-icon { width:20px; height:20px; color:#1cc88a; flex-shrink:0; }
    .pg-pesan-content { flex:1; }
    .pg-pesan strong { display: block; font-size: 12px; color: #1cc88a; margin-bottom: 5px; text-transform:uppercase; letter-spacing:1px; }
    .pg-pesan p { font-size: 14px; color: var(--teks-redup,#aaa); margin: 0; line-height: 1.6; }

    /* ── Filter ── */
    .hasil-filter { display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap; }
    .hasil-filter select,
    .hasil-filter input {
      padding: 11px 14px;
      border: 1px solid var(--card-border, rgba(255,255,255,.12));
      border-radius: 10px; font-size: 14px; font-family: 'Outfit', sans-serif;
      background: var(--abu, #1a1a1a); color: var(--teks-utama, #fff);
      outline: none; transition: border-color .2s;
    }
    [data-theme="light"] .hasil-filter select,
    [data-theme="light"] .hasil-filter input { background: #fff; color: #111; border-color: #d1d5db; }
    .hasil-filter select:focus, .hasil-filter input:focus { border-color: #cc0000; }
    .hasil-filter input { flex: 1; min-width: 220px; }
    .search-field { position:relative; flex:1; display:flex; }
    .search-field .search-icon {
      position:absolute; left:14px; top:50%; transform:translateY(-50%);
      width:16px; height:16px; color:var(--teks-redup,#888); pointer-events:none;
    }
    .search-field input { width:100%; padding-left:40px; }

    /* ── Tabel ── */
    .tabel-box {
      background: var(--abu, #1a1a1a);
      border: 1px solid var(--card-border, rgba(255,255,255,.07));
      border-radius: 16px; overflow: hidden;
    }
    [data-theme="light"] .tabel-box { background:#fff; border-color:#e5e7eb; box-shadow:0 2px 12px rgba(0,0,0,.05); }

    .tabel-head {
      padding: 18px 24px; display:flex; justify-content:space-between; align-items:center;
      border-bottom: 1px solid var(--card-border, rgba(255,255,255,.07));
    }
    [data-theme="light"] .tabel-head { border-color: #f0f0f0; }
    .tabel-head h3 { font-size:16px; font-weight:700; color:var(--teks-utama,#fff); margin:0; }
    [data-theme="light"] .tabel-head h3 { color: #111; }
    .tabel-head small { font-size:12px; color:var(--teks-redup,#888); white-space:nowrap; }

    .tabel-scroll { overflow-x: auto; }
    table { width:100%; border-collapse:collapse; }
    thead tr { background: rgba(255,255,255,.03); }
    [data-theme="light"] thead tr { background: #f9fafb; }
    th {
      padding:12px 20px; text-align:left; font-size:11px; font-weight:700;
      letter-spacing:1px; text-transform:uppercase; color:var(--teks-redup,#888);
      border-bottom:1px solid var(--card-border, rgba(255,255,255,.07)); white-space:nowrap;
    }
    [data-theme="light"] th { border-color: #f0f0f0; }
    td {
      padding:16px 20px; font-size:14px;
      border-bottom:1px solid rgba(255,255,255,.04);
      color:var(--teks-utama,#fff);
    }
    [data-theme="light"] td { color:#333; border-color:#f5f5f5; }
    tr:last-child td { border-bottom:none; }
    tbody tr:hover td { background: rgba(204,0,0,.04); }

    .no-daftar { font-weight:800; color:#cc0000; font-size:13px; }
    .nama-peserta { font-weight:600; display:block; }
    .jk-badge { font-size:11px; color:var(--teks-redup,#888); margin-top:2px; }
    .rekrutmen-label { font-size:12px; color:var(--teks-redup,#888); }

    .badge-lulus {
      display:inline-flex; align-items:center; gap:5px;
      background:rgba(28,200,138,.12); color:#1cc88a;
      border:1px solid rgba(28,200,138,.3);
      padding:5px 10px; border-radius:6px; font-size:11px; font-weight:700;
      letter-spacing:.5px; text-transform:uppercase;
    }
    .badge-lulus .status-icon { width:13px; height:13px; }
    .theme-icon svg { width:20px; height:20px; display:block; }
    #themeMoon { display:none; }
    [data-theme="light"] #themeSun { display:none; }
    [data-theme="light"] #themeMoon { display:block; }

    .pg-diumumkan-at {
      text-align:center; font-size:12px;
      color:var(--teks-redup,#888); margin-top:16px;
    }

    @media (max-width:640px) {
      .pg-hero { padding-top:112px; padding-bottom:36px; }
      .pg-hero h1 { font-size:3.25rem; }
      .pg-meta { align-items:flex-start; line-height:1.6; }
      .pg-wrap { padding:32px 16px 56px; }
      .pg-tunggu { padding:28px 22px; }
      .hasil-filter { display:grid; grid-template-columns:1fr; }
      .search-field { width:100%; }
      .hasil-filter input { width:100%; min-width:0; }
      .tabel-head { align-items:flex-start; gap:8px; }
      th:nth-child(4), td:nth-child(4) { display:none; }
      th, td { padding-left:14px; padding-right:14px; }
    }
  </style>
</head>
<body>

@include('home.navbar')

{{-- Hero --}}
<div class="pg-hero">
  <div class="pg-label">Paskibra Kecamatan Compreng</div>
  <h1>Hasil Seleksi</h1>
  <p>Daftar peserta yang dinyatakan lulus dalam rekrutmen Paskibra Kecamatan Compreng.</p>
  @if($rekrutmenAktif)
  <div class="pg-meta">
    <span><strong>{{ $rekrutmenAktif->nama }}</strong> · {{ $rekrutmenAktif->tanggal_buka->format('d M Y') }}–{{ $rekrutmenAktif->tanggal_tutup->format('d M Y') }}</span>
  </div>
  @endif
</div>

<div class="pg-wrap">

  @if(!$pengaturan->pengumuman_aktif)
  {{-- Belum diumumkan --}}
  <div class="pg-tunggu">
    <span class="pg-status">Informasi Panitia</span>
    <div class="pg-tunggu-title">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M6 3h12M6 21h12M7 3c0 4 2 6 5 9-3 3-5 5-5 9M17 3c0 4-2 6-5 9 3 3 5 5 5 9"/>
      </svg>
      <h2>Pengumuman Belum Tersedia</h2>
    </div>
    <p>Hasil kelulusan belum diumumkan. Informasi ini akan diperbarui setelah panitia menyelesaikan penetapan peserta yang diterima.</p>
    @if($rekrutmenAktif)
    <p style="margin-top:12px;font-size:13px;">
      Rekrutmen: <strong style="color:#cc0000;">{{ $rekrutmenAktif->nama }}</strong>
    </p>
    @endif
  </div>

  @else
  {{-- Sudah diumumkan --}}

  @if($pengaturan->pesan_pengumuman)
  <div class="pg-pesan">
    <svg class="pg-pesan-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M3 11v2a2 2 0 0 0 2 2h2l9 5V4l-9 5H5a2 2 0 0 0-2 2Z"/>
      <path d="M7 15l2 6h4l-3-7M19 9a4 4 0 0 1 0 6"/>
    </svg>
    <div class="pg-pesan-content">
      <strong>Pesan Panitia</strong>
      <p>{{ $pengaturan->pesan_pengumuman }}</p>
    </div>
  </div>
  @endif

  @if($lulusList->isEmpty())
  <div class="pg-tunggu">
    <span class="pg-status">Status Data</span>
    <div class="pg-tunggu-title">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M8 4H6a2 2 0 0 0-2 2v14h16V6a2 2 0 0 0-2-2h-2"/>
        <rect x="8" y="2" width="8" height="4" rx="1"/>
        <path d="M8 11h8M8 15h8"/>
      </svg>
      <h2>Belum Ada Data</h2>
    </div>
    <p>Pengumuman sudah diaktifkan namun belum ada peserta dengan status lulus final.</p>
  </div>

  @else

  {{-- Filter --}}
  <div class="hasil-filter">
    <select id="filterJK" onchange="filterHasil()">
      <option value="">Semua peserta</option>
      <option value="L">Peserta putra</option>
      <option value="P">Peserta putri</option>
    </select>
    <div class="search-field">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
        <circle cx="11" cy="11" r="7"/>
        <path d="m16 16 4 4"/>
      </svg>
      <input type="text" id="searchNama"
             placeholder="Cari nama atau nomor pendaftaran"
             oninput="filterHasil()">
    </div>
  </div>

  <div class="tabel-box">
    <div class="tabel-head">
      <h3>Daftar Peserta Lulus Seleksi</h3>
      <small id="jumlahTampil">{{ $lulusList->count() }} peserta</small>
    </div>
    <div class="tabel-scroll">
      <table id="tabelLulus">
        <thead>
          <tr>
            <th style="width:40px;">#</th>
            <th>No. Pendaftaran</th>
            <th>Nama Peserta</th>
            <th>Asal Sekolah</th>
            <th>Rekrutmen</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($lulusList as $i => $p)
          <tr
            data-jk="{{ $p->jenis_kelamin }}"
            data-nama="{{ strtolower($p->nama_lengkap) }}"
            data-nodaftar="{{ strtolower($p->no_pendaftaran ?? '') }}"
          >
            <td style="color:var(--teks-redup);font-size:12px;">{{ $i + 1 }}</td>
            <td><span class="no-daftar">{{ $p->no_pendaftaran ?? '-' }}</span></td>
            <td>
              <span class="nama-peserta">{{ $p->nama_lengkap }}</span>
            </td>
            <td>{{ $p->nama_sekolah ?? '-' }}</td>
            <td><span class="rekrutmen-label">{{ $p->rekrutmen->nama ?? '-' }}</span></td>
            <td>
              <span class="badge-lulus">
                <svg class="status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="8" r="5"/>
                  <path d="m8.5 12-1 9 4.5-2.5 4.5 2.5-1-9"/>
                </svg>
                Lulus
              </span>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="pg-diumumkan-at">
    Diumumkan: {{ $pengaturan->pengumuman_diaktifkan_at?->translatedFormat('d F Y, H:i') ?? '-' }}
  </div>

  @endif
  @endif

</div>

@include('home.footer')

<script>
  function filterHasil() {
    const jk     = document.getElementById('filterJK').value;
    const search = document.getElementById('searchNama').value.toLowerCase().trim();
    const rows   = document.querySelectorAll('#tabelLulus tbody tr');
    let visible  = 0;
    rows.forEach(row => {
      const ok =
        (!jk     || row.dataset.jk === jk) &&
        (!search || row.dataset.nama.includes(search) || row.dataset.nodaftar.includes(search));
      row.style.display = ok ? '' : 'none';
      if (ok) visible++;
    });
    const el = document.getElementById('jumlahTampil');
    if (el) el.textContent = visible + ' peserta';
  }

  window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    if (nav) nav.style.borderBottomColor = window.scrollY > 50 ? 'rgba(204,0,0,0.25)' : 'rgba(204,0,0,0.15)';
  });
  function toggleMenu() { document.getElementById('navMobile').classList.toggle('open'); }
  document.addEventListener('click', e => {
    const menu = document.getElementById('navMobile');
    const btn  = document.getElementById('hamburger');
    if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) menu.classList.remove('open');
  });

  const html = document.documentElement;
  function applyTheme(t) {
    if (t === 'light') {
      html.setAttribute('data-theme','light');
    } else {
      html.removeAttribute('data-theme');
    }
  }
  const colorScheme = window.matchMedia('(prefers-color-scheme: light)');
  applyTheme(colorScheme.matches ? 'light' : 'dark');
  colorScheme.addEventListener('change', e => {
    applyTheme(e.matches ? 'light' : 'dark');
  });
</script>
</body>
</html>