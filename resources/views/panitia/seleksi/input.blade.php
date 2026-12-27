@extends('layouts.app')
@section('title', 'Input Nilai')

@section('content')
<div class="section-header">
    <h1>Input Nilai Seleksi</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('panitia.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item">
            <a href="{{ route('panitia.seleksi.index', ['rekrutmen_id' => $pendaftaran->rekrutmen_id, 'tahap_id' => $tahap->id]) }}">
                Seleksi
            </a>
        </div>
        <div class="breadcrumb-item active">Input Nilai</div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header">
                <h4>{{ $pendaftaran->nama_lengkap }} — {{ $tahap->nama }}</h4>
            </div>
            <div class="card-body">

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 pl-3">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Info peserta --}}
                <div class="alert alert-light border mb-4">
                    <div class="row">
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <small class="text-muted d-block">No. Pendaftaran</small>
                            <strong>{{ $pendaftaran->no_pendaftaran ?? '-' }}</strong>
                        </div>
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <small class="text-muted d-block">Gender</small>
                            <strong>{{ $pendaftaran->jenis_kelamin === 'L' ? 'Putra' : 'Putri' }}</strong>
                        </div>
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <small class="text-muted d-block">Sekolah</small>
                            <strong>{{ $pendaftaran->nama_sekolah }}</strong>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-muted d-block">KKM</small>
                            <strong>{{ $tahap->passing_grade ?? 70 }}</strong>
                        </div>
                    </div>
                </div>

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0 pl-3">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
                @endif

                <form action="{{ route('panitia.seleksi.simpan', [$pendaftaran, $tahap]) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="alert alert-info py-2">
                        Pedoman nilai: A = Sangat Baik (100), B = Baik (85), C = Cukup (70),
                        D = Kurang (55), E = Sangat Kurang (40). Nilai tahap adalah rata-rata seluruh komponennya.
                    </div>
                    @if($hasil->nilai_total !== null && empty($hasil->nilai_komponen))
                    <div class="alert alert-warning">
                        Nilai tahap ini masih memakai format lama. Pilih nilai A–E untuk setiap komponen agar tersimpan dalam format baru.
                    </div>
                    @endif
                    <div class="row">
                        @foreach($tahap->komponen_penilaian as $komponen)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ $komponen['label'] }}</label>
                                <select name="nilai_komponen[{{ $komponen['key'] }}]"
                                        class="form-control nilai-input"
                                        data-key="{{ $komponen['key'] }}" required>
                                    <option value="">Pilih nilai</option>
                                    @foreach(\App\Models\SeleksiHasil::GRADE_VALUES as $huruf => $angka)
                                    <option value="{{ $huruf }}"
                                        {{ old('nilai_komponen.' . $komponen['key'], data_get($hasil->nilai_komponen, $komponen['key'])) === $huruf ? 'selected' : '' }}>
                                        {{ $huruf }} — {{ \App\Models\SeleksiHasil::GRADE_LABELS[$huruf] }} ({{ $angka }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endforeach
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nilai / Hasil Tahap <small class="text-muted">(otomatis)</small></label>
                                <input type="text" id="nilaiTotal"
                                       class="form-control bg-light" readonly
                                       placeholder="Nilai huruf dan status berdasarkan KKM">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Catatan <small class="text-muted">(opsional)</small></label>
                        <textarea name="catatan" class="form-control" rows="3"
                                  placeholder="Catatan penilaian...">{{ old('catatan', $hasil->catatan) }}</textarea>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('panitia.seleksi.index', ['rekrutmen_id' => $pendaftaran->rekrutmen_id, 'tahap_id' => $tahap->id]) }}"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Nilai
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    const kkm    = {{ $tahap->passing_grade ?? 70 }};
    const gradeValues = { A: 100, B: 85, C: 70, D: 55, E: 40 };
    const gradeFromScore = score => score >= 92.5 ? 'A'
        : score >= 77.5 ? 'B'
        : score >= 62.5 ? 'C'
        : score >= 47.5 ? 'D'
        : 'E';

    function hitungTotal() {
        const inputs = [...document.querySelectorAll('.nilai-input')];
        const values = inputs
            .map(input => input.value ? gradeValues[input.value] : null)
            .filter(value => value !== null);

        const el = document.getElementById('nilaiTotal');

        if (!inputs.length || values.length !== inputs.length) {
            el.value     = '';
            el.className = 'form-control bg-light';
            return;
        }

        const nilai = values.reduce((sum, value) => sum + value, 0) / values.length;
        const huruf = gradeFromScore(nilai);
        const lolos = nilai >= kkm;

        el.value     = `${huruf} (${nilai.toFixed(2)}) — ${lolos ? '✅ Lolos' : '❌ Tidak Lolos'}`;
        el.className = 'form-control bg-light font-weight-bold ' + (lolos ? 'text-success' : 'text-danger');
    }

    document.querySelectorAll('.nilai-input').forEach(input => input.addEventListener('change', hitungTotal));
    hitungTotal();
</script>
@endpush