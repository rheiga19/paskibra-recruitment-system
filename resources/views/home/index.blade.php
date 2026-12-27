<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'Paskibra Compreng') }}</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
  <script>
    if (window.matchMedia('(prefers-color-scheme: light)').matches) {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

@include('home.navbar')

{{-- HERO --}}
<section class="hero" id="hero">
  <div class="hero-bg"></div>
  <div class="hero-pattern"><div class="hero-pattern-inner"></div></div>
  <div class="hero-garuda">🦅</div>
  <div class="hero-flag">
    <div class="flag-merah"></div>
    <div class="flag-putih"></div>
    <div class="flag-shine"></div>
  </div>
  <div class="hero-content">
    <div class="hero-badge" @if($rekrutmenAktif) style="background:rgba(28,200,138,.15);border-color:rgba(28,200,138,.4);color:#1cc88a;" @endif>
      <span class="badge-dot" @if($rekrutmenAktif) style="background:#1cc88a;box-shadow:0 0 0 3px rgba(28,200,138,.3);" @endif></span>
      @if($rekrutmenAktif) Pendaftaran {{ $rekrutmenAktif->tahun }} Dibuka
      @else Paskibra Kecamatan Compreng @endif
    </div>
    <h1 class="hero-title">
      PASUKAN<br><span class="accent">PENGIBAR</span><br><span class="gold">BENDERA</span>
    </h1>
    <p class="hero-subtitle">
      Bergabunglah dengan generasi penerus kebanggaan Kecamatan Compreng yang terpilih untuk mengibarkan Sang Saka Merah Putih. Seleksi ketat, pembekalan intensif, kehormatan seumur hidup.
    </p>
    <div class="hero-cta">
      @auth
        <a href="#" class="btn-hero-primary">
          Daftar Sekarang <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      @else
        <a href="{{ route('register') }}" class="btn-hero-primary">
          Daftar Sekarang <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      @endauth
      <a href="#tentang" class="btn-hero-secondary">Pelajari Lebih Lanjut</a>
    </div>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num">{{ ($rekrutmenAktif && ($rekrutmenAktif->kuota_putra + $rekrutmenAktif->kuota_putri) > 0) ? ($rekrutmenAktif->kuota_putra + $rekrutmenAktif->kuota_putri) : '32' }}<span class="stat-accent">+</span></div>
        <div class="stat-label">Kuota Peserta</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">{{ $tahapSeleksi->count() ?: '5' }}</div>
        <div class="stat-label">Tahap Seleksi</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">{{ $rekrutmenAktif ? $rekrutmenAktif->tahun : date('Y') }}</div>
        <div class="stat-label">Angkatan</div>
      </div>
    </div>
  </div>
  <div class="hero-scroll"><div class="scroll-line"></div>Scroll untuk lebih</div>
</section>

{{-- MARQUEE --}}
<div class="marquee-section">
  <div class="marquee-track">
    @php $items = ['MERAH PUTIH','KEHORMATAN BANGSA','SELEKSI '.date('Y'),'PENGABDIAN TULUS','INDONESIA MERDEKA','KECAMATAN COMPRENG','UPACARA KENEGARAAN']; @endphp
    @foreach(array_merge($items,$items) as $item)
      <div class="marquee-item"><div class="marquee-dot"></div>{{ $item }}</div>
    @endforeach
  </div>
</div>

{{-- TENTANG --}}
<section class="section" id="tentang">
  <div class="about-grid">
    <div class="about-visual">
      <div class="about-card-main" style="padding:0;overflow:visible;background:none;border:none;">
        <div style="position:relative;border-radius:20px;overflow:hidden;aspect-ratio:4/3;box-shadow:0 24px 64px rgba(0,0,0,.5);">
          <img src="{{ asset('images/paskibra1.png') }}" alt="Paskibra Kecamatan Compreng" style="width:100%;height:100%;object-fit:cover;display:block;">
          <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.65) 0%,transparent 55%);pointer-events:none;"></div>
          <div style="position:absolute;bottom:0;left:0;right:0;padding:20px 22px;">
            <div style="font-family:'Bebas Neue',sans-serif;font-size:18px;letter-spacing:3px;color:#fff;line-height:1.2;">PASKIBRA {{ date('Y') }}</div>
            <div style="font-size:12px;color:rgba(255,255,255,.65);margin-top:3px;">Kecamatan Compreng, Kabupaten Subang</div>
          </div>
          <div style="position:absolute;top:14px;right:14px;display:flex;align-items:center;gap:7px;background:rgba(0,0,0,.45);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.2);border-radius:20px;padding:5px 13px;font-size:12px;color:#fff;font-weight:700;letter-spacing:1px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 21V5m0 1c5-4 9 4 16 0v10c-7 4-11-4-16 0"/>
            </svg>
            RESMI
          </div>
        </div>
        <div class="about-card-badge" style="margin-top:14px;">
          <div class="badge-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="8" r="5"/>
              <path d="m8.5 12-1 9 4.5-2.5 4.5 2.5-1-9"/>
            </svg>
          </div>
          <div>
            <div class="badge-text-title">Program Resmi Kecamatan</div>
            <div class="badge-text-sub">Kecamatan Compreng, Subang</div>
          </div>
        </div>
      </div>
      <div class="about-float-card">
        <div class="float-num">17</div>
        <div class="float-label">Agustus Setiap Tahun</div>
      </div>
    </div>
    <div>
      <div class="section-label">Tentang Kami</div>
      <h2 class="section-title">Menjaga Kehormatan<br>Sang Saka Merah Putih</h2>
      <p class="section-desc">Paskibra Kecamatan Compreng adalah program pembinaan generasi muda terpilih yang diberi kehormatan untuk mengibarkan Bendera Merah Putih dalam Upacara Peringatan Hari Kemerdekaan tingkat kecamatan.</p>
      <div class="about-features">
        <div class="feature-row"><div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/><path d="M8 7h8M8 11h6"/></svg></div><div><div class="feature-title">Pembekalan Intensif</div><div class="feature-desc">Pelatihan fisik, mental, wawasan kebangsaan, dan pembentukan karakter selama persiapan.</div></div></div>
        <div class="feature-row"><div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="5"/><path d="m8.5 12-1 9 4.5-2.5 4.5 2.5-1-9"/></svg></div><div><div class="feature-title">Seleksi Berjenjang</div><div class="feature-desc">Seleksi administrasi, tes fisik, dan wawancara dengan penilaian ketat oleh panitia.</div></div></div>
        <div class="feature-row"><div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><div class="feature-title">Jaringan Alumni</div><div class="feature-desc">Bergabung dengan komunitas alumni Paskibra Compreng yang terus berkembang setiap tahunnya.</div></div></div>
      </div>
    </div>
  </div>
</section>

{{-- ── ALUR PENDAFTARAN — SINKRON DENGAN DATABASE ── --}}
<section class="section daftar-section" id="pendaftaran">
  <div class="daftar-header">
    <div class="section-label">Alur Pendaftaran</div>
    <h2 class="section-title">Tahapan Seleksi {{ $rekrutmenAktif ? $rekrutmenAktif->tahun : date('Y') }}</h2>
    <p class="section-desc">Ikuti langkah-langkah berikut untuk mendaftarkan diri sebagai calon Paskibra Kecamatan Compreng.</p>
  </div>

  <div class="timeline">
    <div class="timeline-progress"></div>

    @if($rekrutmenAktif)

      @php
        $now        = now();
        $sudahTutup = $now->gt($rekrutmenAktif->tanggal_tutup);
        $sedangBuka = $rekrutmenAktif->isSedangBuka();

        // Pendaftaran dianggap DONE jika:
        // - sudah lewat tanggal tutup, ATAU
        // - ada tahap seleksi yang sudah aktif atau sudah diumumkan
        $adaTahapBerjalan = $tahapSeleksi->contains(fn($t) => $t->is_aktif || $t->is_diumumkan);
        $pendaftaranDone  = $sudahTutup || $adaTahapBerjalan;

        $dotPendaftaran   = $pendaftaranDone ? 'done' : ($sedangBuka ? 'active' : '');
        $labelPendaftaran = $pendaftaranDone ? '' : '1';
      @endphp

      {{-- Step 1: Pendaftaran Online --}}
      <div class="tl-step">
        <div class="tl-dot {{ $dotPendaftaran }}">
          @if($pendaftaranDone)
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
          @else
            {{ $labelPendaftaran }}
          @endif
        </div>
        <div class="tl-date">
          {{ $rekrutmenAktif->tanggal_buka->format('d M') }} – {{ $rekrutmenAktif->tanggal_tutup->format('d M Y') }}
        </div>
        <div class="tl-title">Pendaftaran Online</div>
        <div class="tl-desc">
          Buat akun, isi profil lengkap, dan upload semua dokumen persyaratan
          @if($sedangBuka && !$adaTahapBerjalan)
            <br><span style="color:#1cc88a;font-size:12px;font-weight:600;">● Sedang Dibuka</span>
          @elseif($pendaftaranDone && !$adaTahapBerjalan)
            <br><span style="color:var(--teks-redup);font-size:12px;">Pendaftaran ditutup</span>
          @elseif($pendaftaranDone)
            <br><span style="color:var(--teks-redup);font-size:12px;">Pendaftaran selesai</span>
          @endif
        </div>
      </div>

      {{-- Tahap Seleksi dari DB --}}
      @foreach($tahapSeleksi as $i => $tahap)
        @php
          // Logika status:
          // done   = is_diumumkan true (hasil sudah diumumkan)
          // active = is_aktif true tapi belum diumumkan
          // kosong = belum dimulai
          if ($tahap->is_diumumkan) {
              $dot   = 'done';
              $label = '';
          } elseif ($tahap->is_aktif) {
              $dot   = 'active';
              $label = $tahap->urutan + 1;
          } else {
              $dot   = '';
              $label = $tahap->urutan + 1;
          }

          $tglPengumuman = $tahap->tanggal_pengumuman
              ? $tahap->tanggal_pengumuman->format('d M Y')
              : null;
        @endphp

        <div class="tl-step">
          <div class="tl-dot {{ $dot }}">
            @if($tahap->is_diumumkan)
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
            @else
              {{ $label }}
            @endif
          </div>
          <div class="tl-date">
            @if($tglPengumuman)
              Pengumuman: {{ $tglPengumuman }}
            @else
              {{ $rekrutmenAktif->tahun }}
            @endif
          </div>
          <div class="tl-title">{{ $tahap->nama }}</div>
          <div class="tl-desc">
            {{ $tahap->deskripsi ?: 'Proses seleksi tahap '.$tahap->urutan }}
            @if($tahap->is_aktif && !$tahap->is_diumumkan)
              <br><span style="color:#f6c23e;font-size:12px;font-weight:600;">● Sedang Berlangsung</span>
            @elseif($tahap->is_diumumkan)
              <br><span style="color:#1cc88a;font-size:12px;font-weight:600;">Hasil Diumumkan</span>
            @endif
          </div>
        </div>
      @endforeach

      {{-- Step Final: 17 Agustus --}}
      @php
        $tahunIni   = $rekrutmenAktif->tahun;
        $tgl17Agt   = \Carbon\Carbon::create($tahunIni, 8, 17);
        $sudah17Agt = $now->gte($tgl17Agt);
        // Selesai 17 Agustus jika semua tahap diumumkan dan hari sudah lewat
        $semuaDone  = $tahapSeleksi->isNotEmpty() && $tahapSeleksi->every(fn($t) => $t->is_diumumkan);
        $dot17      = ($sudah17Agt && $semuaDone) ? 'done' : ($sudah17Agt ? 'active' : '');
        $label17    = ($sudah17Agt && $semuaDone) ? '' : '17';
      @endphp

      <div class="tl-step">
        <div class="tl-dot {{ $dot17 }}">
          @if($sudah17Agt && $semuaDone)
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
          @else
            {{ $label17 }}
          @endif
        </div>
        <div class="tl-date">17 Agustus {{ $tahunIni }}</div>
        <div class="tl-title">Upacara HUT RI ke-{{ $tahunIni - 1945 }}</div>
        <div class="tl-desc">
          Momen kehormatan tertinggi bagi pejuang Compreng
          @if($sudah17Agt && $semuaDone)
            <br><span style="color:#1cc88a;font-size:12px;font-weight:600;"><svg class="timeline-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg> Selesai</span>
          @elseif($sudah17Agt)
            <br><span style="color:#f6c23e;font-size:12px;font-weight:600;">● Berlangsung</span>
          @endif
        </div>
      </div>

    @else

      {{-- Tidak ada rekrutmen aktif — tampil placeholder --}}
      <div class="tl-step">
        <div class="tl-dot">1</div>
        <div class="tl-date">TBA</div>
        <div class="tl-title">Pendaftaran Online</div>
        <div class="tl-desc">Buat akun, isi profil lengkap, dan upload semua dokumen persyaratan</div>
      </div>
      <div class="tl-step">
        <div class="tl-dot">2</div>
        <div class="tl-date">TBA</div>
        <div class="tl-title">Seleksi Administrasi</div>
        <div class="tl-desc">Verifikasi berkas dan kelengkapan dokumen oleh panitia</div>
      </div>
      <div class="tl-step">
        <div class="tl-dot">3</div>
        <div class="tl-date">TBA</div>
        <div class="tl-title">Seleksi Lanjutan</div>
        <div class="tl-desc">Tes fisik, wawancara, dan penilaian akhir oleh panitia</div>
      </div>
      <div class="tl-step">
        <div class="tl-dot">17</div>
        <div class="tl-date">17 Agustus {{ date('Y') }}</div>
        <div class="tl-title">Upacara HUT RI ke-{{ date('Y') - 1945 }}</div>
        <div class="tl-desc">Momen kehormatan tertinggi bagi pejuang Compreng</div>
      </div>

    @endif
  </div>
</section>

{{-- SYARAT --}}
<section class="section" id="syarat">
  <div class="section-label">Persyaratan</div>
  <h2 class="section-title">Syarat & Ketentuan Pendaftar</h2>
  <div class="req-grid">
    <div class="req-card"><div class="req-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg></div><div class="req-card-title">Persyaratan Umum</div><ul><li>Warga Negara Indonesia</li><li>Berdomisili di Kecamatan Compreng</li><li>Siswa aktif SMA/MA/SMK</li><li>Berbadan sehat jasmani & rohani</li><li>Belum pernah menjadi anggota Paskibra</li></ul></div>
    <div class="req-card"><div class="req-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg></div><div class="req-card-title">Dokumen Wajib</div><ul><li>Pas foto terbaru 4×6</li><li>Sertifikat kegiatan ekstrakurikuler</li><li>Surat keterangan sehat</li><li>Surat izin orang tua / wali</li></ul></div>
    <div class="req-card"><div class="req-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7" cy="5" r="2"/><path d="m8 7 3 3 3-1 2 2M8 8l-2 5 4 2-1 6M11 11l-2 5m5-7 2-4 3 1"/></svg></div><div class="req-card-title">Kriteria Fisik</div><ul><li>Tinggi badan min. 165 cm (putra)</li><li>Tinggi badan min. 155 cm (putri)</li><li>Lulus tes kesehatan dasar</li><li>Kemampuan baris-berbaris dasar</li><li>Bebas narkoba dan tidak merokok</li></ul></div>
  </div>
</section>

{{-- BERITA --}}
<section class="section" id="berita">
  <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:32px;">
    <div>
      <div class="section-label">Berita & Info</div>
      <h2 class="section-title" style="margin-bottom:0;">Informasi Terkini</h2>
    </div>
    <a href="{{ route('berita.index') }}" style="display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(204,0,0,.4);color:#cc0000;padding:10px 20px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;transition:all .2s;white-space:nowrap;" onmouseover="this.style.background='rgba(204,0,0,.08)'" onmouseout="this.style.background='transparent'">
      Semua Berita <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </a>
  </div>
  <div class="news-grid">
    @forelse($berita as $i => $b)
    <a href="{{ route('berita.show', $b) }}" class="news-card {{ $i === 0 ? 'featured' : '' }}">
      <div class="news-img">
        @if($b->gambar)<img src="{{ asset('storage/'.$b->gambar) }}" alt="{{ $b->judul }}" style="width:100%;height:100%;object-fit:cover;">@else🏛️@endif
      </div>
      <div class="news-body">
        <div class="news-cat">Berita</div>
        <div class="news-title">{{ $b->judul }}</div>
        <div class="news-meta">{{ $b->created_at->translatedFormat('d F Y') }}</div>
      </div>
    </a>
    @empty
    <div class="news-card featured">
      <div class="news-img">🏛️</div>
      <div class="news-body">
        <div class="news-cat">Pengumuman</div>
        <div class="news-title">Pendaftaran Paskibra {{ date('Y') }} Resmi Dibuka</div>
        <div class="news-meta">{{ date('d M Y') }}</div>
      </div>
    </div>
    @endforelse
  </div>
</section>

{{-- GALERI --}}
<section class="section" id="galeri">
  <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:32px;">
    <div>
      <div class="section-label">Galeri</div>
      <h2 class="section-title" style="margin-bottom:0;">Momen Bersejarah</h2>
    </div>
    <a href="{{ route('galeri.index') }}" style="display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(204,0,0,.4);color:#cc0000;padding:10px 20px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;transition:all .2s;white-space:nowrap;" onmouseover="this.style.background='rgba(204,0,0,.08)'" onmouseout="this.style.background='transparent'">
      Semua Foto <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </a>
  </div>
  <div class="gallery-grid">
    @forelse($galeri as $g)
    <a href="{{ route('galeri.show', $g) }}" class="gallery-item">
      <img src="{{ asset('storage/'.$g->path) }}" alt="{{ $g->judul }}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;">
      <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.7) 0%,transparent 60%);opacity:0;transition:opacity .25s;display:flex;align-items:flex-end;padding:14px;" class="gallery-overlay">
        <span style="color:#fff;font-size:13px;font-weight:600;line-height:1.3;">{{ $g->judul }}</span>
      </div>
    </a>
    @empty
    <div class="gallery-item">🎖️</div>
    <div class="gallery-item">🏛️</div>
    <div class="gallery-item" style="font-size:80px;">🦅</div>
    <div class="gallery-item">🇮🇩</div>
    <div class="gallery-item">🏅</div>
    <div class="gallery-item">✊</div>
    @endforelse
  </div>
</section>

{{-- FAQ --}}
<section class="section" id="faq">
  <div style="text-align:center;margin-bottom:16px;">
    <div class="section-label" style="justify-content:center;">FAQ</div>
    <h2 class="section-title">Pertanyaan Umum</h2>
  </div>
  <div class="faq-list">
    <div class="faq-item open">
      <div class="faq-q" onclick="toggleFaq(this)">Apakah pendaftaran sudah dibuka? <span class="faq-toggle">+</span></div>
      <div class="faq-a">@if($rekrutmenAktif) Ya! Pendaftaran {{ $rekrutmenAktif->nama }} sudah dibuka mulai {{ $rekrutmenAktif->tanggal_buka->translatedFormat('d F Y') }} hingga {{ $rekrutmenAktif->tanggal_tutup->translatedFormat('d F Y') }}. @else Saat ini pendaftaran belum dibuka. Pantau terus website ini untuk informasi terbaru. @endif</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">Apakah ada biaya pendaftaran? <span class="faq-toggle">+</span></div>
      <div class="faq-a">Tidak ada biaya pendaftaran. Seluruh proses seleksi Paskibra Kecamatan Compreng tidak dipungut biaya apapun.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">Berapa tinggi badan minimum yang diperlukan? <span class="faq-toggle">+</span></div>
      <div class="faq-a">Tinggi badan minimum adalah 165 cm untuk peserta putra dan 155 cm untuk peserta putri.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">Siapa saja yang bisa mendaftar? <span class="faq-toggle">+</span></div>
      <div class="faq-a">Seleksi Paskibra Kecamatan Compreng hanya diperuntukkan bagi siswa aktif SMA, SMK, maupun MA kelas X. Siswa SMP/MTs tidak dapat mendaftar pada seleksi tingkat kecamatan ini.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">Bagaimana cara mengetahui hasil seleksi? <span class="faq-toggle">+</span></div>
      <div class="faq-a">Hasil seleksi akan diumumkan melalui halaman pengumuman di website ini dan bisa dipantau melalui dashboard akun masing-masing peserta.</div>
    </div>
  </div>
</section>

{{-- CTA BANNER --}}
<div class="cta-banner">
  <h2>SIAP MENGHARUMKAN NAMA COMPRENG?</h2>
  <p>Jadilah bagian dari generasi penerus kebanggaan Kecamatan Compreng. Daftarkan diri sekarang sebelum pendaftaran ditutup.</p>
  <div class="cta-actions">
    @auth
      <a href="#" class="btn-hero-primary">Daftar Sekarang <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
    @else
      <a href="{{ route('register') }}" class="btn-hero-primary">Daftar Sekarang <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
    @endauth
    <a href="{{ route('pengumuman') }}" class="btn-hero-secondary">Lihat Pengumuman</a>
  </div>
</div>

@include('home.footer')

<style>
  .gallery-item:hover .gallery-overlay { opacity: 1 !important; }
  .gallery-item { position: relative; overflow: hidden; }
</style>

<script>
  window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    nav.style.borderBottomColor = window.scrollY > 50 ? 'rgba(204,0,0,0.25)' : 'rgba(204,0,0,0.15)';
  });
  function toggleMenu() { document.getElementById('navMobile').classList.toggle('open'); }
  document.addEventListener('click', (e) => {
    const menu = document.getElementById('navMobile');
    const btn  = document.getElementById('hamburger');
    if (!menu.contains(e.target) && !btn.contains(e.target)) menu.classList.remove('open');
  });
  function toggleFaq(el) {
    const item = el.parentElement;
    const wasOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
    if (!wasOpen) item.classList.add('open');
  }
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.style.opacity='1'; e.target.style.transform='translateY(0)'; }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.req-card,.news-card,.faq-item,.feature-row,.tl-step,.gallery-item').forEach(el => {
    el.style.opacity='0'; el.style.transform='translateY(20px)';
    el.style.transition='opacity 0.5s ease, transform 0.5s ease';
    observer.observe(el);
  });
  const html=document.documentElement;
  function applyTheme(t){
    if(t==='light'){html.setAttribute('data-theme','light');}
    else{html.removeAttribute('data-theme');}
  }
  const colorScheme=window.matchMedia('(prefers-color-scheme: light)');
  applyTheme(colorScheme.matches?'light':'dark');
  colorScheme.addEventListener('change',(e)=>{
    applyTheme(e.matches?'light':'dark');
  });
</script>
</body>
</html>