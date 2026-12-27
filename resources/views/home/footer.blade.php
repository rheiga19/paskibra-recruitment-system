<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="{{ route('home') }}" class="nav-logo">
        <div class="nav-logo-emblem">
          <img src="{{ asset('images/logo.png') }}" alt="Logo Paskibra">
        </div>
        <div>
          <div class="nav-logo-text">PASKIBRA</div>
          <div class="nav-logo-sub">Kec. Compreng</div>
        </div>
      </a>
      <p>Sekretariat Pasukan Pengibar Bendera Kecamatan Compreng, Kabupaten Subang.</p>
    </div>

    <div class="footer-col">
      <h4>Halaman</h4>
      <ul>
        <li><a href="{{ url('/') }}#tentang">Tentang</a></li>
        <li><a href="{{ url('/') }}#pendaftaran">Pendaftaran</a></li>
        <li><a href="{{ route('berita.index') }}">Berita</a></li>
        <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
        <li><a href="{{ route('pengumuman') }}">Pengumuman</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Sekretariat</h4>
      <ul class="footer-contact">
        @php $p = app(\App\Models\Pengaturan::class)::ambil(); @endphp
        <li>{{ $p->alamat_sekretariat ?: 'Jl. Raya Compreng, Subang' }}</li>
        @if($p->no_hp_panitia)
          <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $p->no_hp_panitia) }}">{{ $p->no_hp_panitia }}</a></li>
        @endif
        <li>Senin–Jumat, 08.00–16.00</li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© {{ date('Y') }} Paskibra Kecamatan Compreng</p>
    <a class="back-to-top" href="#hero" onclick="window.scrollTo({top:0,behavior:'smooth'}); return false;">Kembali ke atas</a>
  </div>
</footer>
