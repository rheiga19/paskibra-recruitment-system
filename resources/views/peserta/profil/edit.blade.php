@extends('layouts.app')
@section('title', 'Biodata Pendaftaran')

@section('content')
<div class="section-header">
    <h1>Biodata Pendaftaran</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('peserta.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item active">Biodata Pendaftaran</div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
@endif

<p class="text-muted mb-4">Formulir ini berisi data resmi yang digunakan untuk proses pendaftaran. Nama akun dan foto profil dapat diubah terpisah di <a href="{{ route('profile.edit') }}">Profil Akun</a>.</p>

{{-- Cek apakah sudah mendaftar --}}
@php
    $rekrutmenAktif  = \App\Models\Rekrutmen::where('is_aktif', true)->latest()->first();
    $sudahMendaftar  = $rekrutmenAktif
        ? \App\Models\Pendaftaran::where('user_id', auth()->id())
            ->where('rekrutmen_id', $rekrutmenAktif->id)->exists()
        : false;
@endphp

{{-- Banner peringatan jika belum mendaftar --}}
@if(!$sudahMendaftar)
<div class="alert" style="background:linear-gradient(135deg,#fff3cd,#ffe69c);border-left:5px solid #f6c23e;border-radius:10px;">
    <div class="d-flex align-items-start">
        <i class="fas fa-exclamation-triangle fa-2x text-warning mr-3 mt-1"></i>
        <div>
            <strong style="font-size:15px;">⚠️ Periksa kembali data Anda sebelum mendaftar!</strong>
            <p class="mb-0 mt-1 text-dark">
                Pastikan semua data yang diisi sudah <strong>benar dan sesuai dokumen resmi</strong>.
                Setelah Anda menekan tombol <strong>Daftar</strong>, biodata dan dokumen
                <strong>tidak dapat diubah lagi</strong>. Jika ada kesalahan data setelah mendaftar,
                hubungi panitia secara langsung.
            </p>
        </div>
    </div>
</div>
@else
{{-- Banner jika sudah mendaftar — form dikunci --}}
<div class="alert alert-danger" style="border-left:5px solid #e3342f;border-radius:10px;">
    <div class="d-flex align-items-start">
        <i class="fas fa-lock fa-2x text-danger mr-3 mt-1"></i>
        <div>
            <strong style="font-size:15px;">🔒 Biodata Terkunci</strong>
            <p class="mb-0 mt-1">
                Anda sudah mengirimkan pendaftaran. Biodata <strong>tidak dapat diubah</strong>.
                Jika ada kesalahan data, silakan hubungi panitia secara langsung.
            </p>
        </div>
    </div>
</div>
@endif

<form action="{{ route('peserta.profil.update') }}" method="POST">
@csrf @method('PUT')

{{-- Data Diri --}}
<div class="card">
    <div class="card-header">
        <h4><i class="fas fa-user mr-2 text-primary"></i>Data Diri</h4>
    </div>
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 pl-3">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap"
                           class="form-control @error('nama_lengkap') is-invalid @enderror"
                           value="{{ old('nama_lengkap', $profil->nama_lengkap) }}"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>NIK <span class="text-danger">*</span></label>
                    <input type="text" name="nik"
                           class="form-control @error('nik') is-invalid @enderror"
                           value="{{ old('nik', $profil->nik) }}" maxlength="16"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin"
                            class="form-control @error('jenis_kelamin') is-invalid @enderror"
                            {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                        <option value="">Pilih...</option>
                        <option value="L" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki (Putra)</option>
                        <option value="P" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan (Putri)</option>
                    </select>
                    @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" name="tempat_lahir"
                           class="form-control @error('tempat_lahir') is-invalid @enderror"
                           value="{{ old('tempat_lahir', $profil->tempat_lahir) }}"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_lahir"
                           class="form-control @error('tanggal_lahir') is-invalid @enderror"
                           value="{{ old('tanggal_lahir', $profil->tanggal_lahir?->format('Y-m-d')) }}"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>No. HP / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $profil->no_hp) }}"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Golongan Darah</label>
                    <select name="golongan_darah" class="form-control" {{ $sudahMendaftar ? 'disabled' : '' }}>
                        <option value="">Tidak tahu</option>
                        @foreach(['A','B','AB','O'] as $gd)
                        <option value="{{ $gd }}" {{ old('golongan_darah', $profil->golongan_darah) == $gd ? 'selected' : '' }}>{{ $gd }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Tinggi Badan (cm) <span class="text-danger">*</span></label>
                    <input type="number" name="tinggi_badan"
                           class="form-control @error('tinggi_badan') is-invalid @enderror"
                           value="{{ old('tinggi_badan', $profil->tinggi_badan) }}"
                           min="100" max="250"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('tinggi_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Berat Badan (kg) <span class="text-danger">*</span></label>
                    <input type="number" name="berat_badan"
                           class="form-control @error('berat_badan') is-invalid @enderror"
                           value="{{ old('berat_badan', $profil->berat_badan) }}"
                           min="20" max="200"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('berat_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label>Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="alamat_lengkap"
                              class="form-control @error('alamat_lengkap') is-invalid @enderror"
                              rows="2" {{ $sudahMendaftar ? 'disabled' : 'required' }}>{{ old('alamat_lengkap', $profil->alamat_lengkap) }}</textarea>
                    @error('alamat_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label>Prestasi / Penghargaan</label>
                    <textarea name="prestasi" class="form-control" rows="2"
                              placeholder="Contoh: Juara 1 PBB tingkat kecamatan 2024"
                              {{ $sudahMendaftar ? 'disabled' : '' }}>{{ old('prestasi', $profil->prestasi) }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Data Sekolah --}}
<div class="card">
    <div class="card-header">
        <h4><i class="fas fa-school mr-2 text-primary"></i>Data Sekolah</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Sekolah <span class="text-danger">*</span></label>
                    <input type="text" name="nama_sekolah"
                           class="form-control @error('nama_sekolah') is-invalid @enderror"
                           value="{{ old('nama_sekolah', $profil->nama_sekolah) }}"
                           {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                    @error('nama_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Jenjang <span class="text-danger">*</span></label>
                    <select name="jenjang"
                            class="form-control @error('jenjang') is-invalid @enderror"
                            {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                        <option value="">Pilih...</option>
                        @foreach(['SMA','MA','SMK'] as $j)
                        <option value="{{ $j }}" {{ old('jenjang', $profil->jenjang) == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Kelas <span class="text-danger">*</span></label>
                    <select name="kelas"
                            class="form-control @error('kelas') is-invalid @enderror"
                            {{ $sudahMendaftar ? 'disabled' : 'required' }}>
                        <option value="">Pilih...</option>
                        @foreach(['X'] as $k)
                        <option value="{{ $k }}" {{ old('kelas', $profil->kelas) == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Data Orang yang Bisa Dihubungi --}}
<div class="card">
    <div class="card-header">
        <h4><i class="fas fa-users mr-2 text-primary"></i>Data Orang yang Bisa Dihubungi</h4>
    </div>
    <div class="card-body">
        <p class="text-muted">Tambahkan sampai 4 orang yang dapat dihubungi. Semua data bersifat opsional.</p>
        @php
            $daftarKontak = old('kontak_dihubungi', $profil->kontak_dihubungi ?? []);
            $daftarKontak = is_array($daftarKontak) ? array_values($daftarKontak) : [];
            if ($daftarKontak === []) {
                $daftarKontak = [['nama' => '', 'hubungan' => '', 'telepon' => '']];
            }
        @endphp

        <div id="kontak-dihubungi-list">
            @foreach($daftarKontak as $index => $kontak)
            <div class="card bg-light mb-3 kontak-dihubungi-item">
                <div class="card-body">
                    <h6 class="mb-3">Orang yang bisa dihubungi</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nama lengkap <small class="text-muted">(opsional)</small></label>
                                <input type="text" name="kontak_dihubungi[{{ $index }}][nama]"
                                       class="form-control @error("kontak_dihubungi.$index.nama") is-invalid @enderror"
                                       value="{{ $kontak['nama'] ?? '' }}" maxlength="100"
                                       {{ $sudahMendaftar ? 'disabled' : '' }}>
                                @error("kontak_dihubungi.$index.nama")<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Hubungan <small class="text-muted">(opsional)</small></label>
                                <select name="kontak_dihubungi[{{ $index }}][hubungan]"
                                        class="form-control @error("kontak_dihubungi.$index.hubungan") is-invalid @enderror"
                                        {{ $sudahMendaftar ? 'disabled' : '' }}>
                                    <option value="">Pilih hubungan</option>
                                    @foreach(['Ayah', 'Ibu', 'Wali', 'Kakak'] as $hubungan)
                                    <option value="{{ $hubungan }}" {{ ($kontak['hubungan'] ?? '') === $hubungan ? 'selected' : '' }}>{{ $hubungan }}</option>
                                    @endforeach
                                </select>
                                @error("kontak_dihubungi.$index.hubungan")<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nomor telepon <small class="text-muted">(opsional)</small></label>
                                <input type="text" name="kontak_dihubungi[{{ $index }}][telepon]"
                                       class="form-control @error("kontak_dihubungi.$index.telepon") is-invalid @enderror"
                                       value="{{ $kontak['telepon'] ?? '' }}" maxlength="15"
                                       {{ $sudahMendaftar ? 'disabled' : '' }}>
                                @error("kontak_dihubungi.$index.telepon")<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    @unless($sudahMendaftar)
                    <button type="button" class="btn btn-sm btn-outline-danger hapus-kontak">
                        <i class="fas fa-times mr-1"></i> Hapus data ini
                    </button>
                    @endunless
                </div>
            </div>
            @endforeach
        </div>

        @error('kontak_dihubungi')<div class="text-danger mb-2">{{ $message }}</div>@enderror

        @unless($sudahMendaftar)
        <button type="button" id="tambah-kontak" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-plus mr-1"></i> Tambah orang yang bisa dihubungi
        </button>
        @endunless

        @if(!$profil->kontak_dihubungi && ($profil->nama_ayah || $profil->nama_ibu || $profil->nama_wali))
            <small class="form-text text-muted mt-3">
                Data biodata lama: Ayah {{ $profil->nama_ayah ?? '-' }},
                Ibu {{ $profil->nama_ibu ?? '-' }},
                Wali {{ $profil->nama_wali ?? '-' }}.
                Silakan pilih orang yang ingin dimasukkan ke data kontak di atas.
            </small>
        @endif
    </div>
</div>

<div class="d-flex justify-content-between mb-4">
    <a href="{{ route('peserta.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
    @if(!$sudahMendaftar)
    <button type="submit" class="btn btn-primary px-5">
        <i class="fas fa-save mr-1"></i> Simpan Biodata
    </button>
    @else
    <span class="btn btn-secondary px-5 disabled">
        <i class="fas fa-lock mr-1"></i> Terkunci
    </span>
    @endif
</div>

</form>

@unless($sudahMendaftar)
<template id="kontak-dihubungi-template">
    <div class="card bg-light mb-3 kontak-dihubungi-item">
        <div class="card-body">
            <h6 class="mb-3">Orang yang bisa dihubungi</h6>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nama lengkap <small class="text-muted">(opsional)</small></label>
                        <input type="text" name="kontak_dihubungi[__INDEX__][nama]" class="form-control" maxlength="100">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Hubungan <small class="text-muted">(opsional)</small></label>
                        <select name="kontak_dihubungi[__INDEX__][hubungan]" class="form-control">
                            <option value="">Pilih hubungan</option>
                            <option value="Ayah">Ayah</option>
                            <option value="Ibu">Ibu</option>
                            <option value="Wali">Wali</option>
                            <option value="Kakak">Kakak</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nomor telepon <small class="text-muted">(opsional)</small></label>
                        <input type="text" name="kontak_dihubungi[__INDEX__][telepon]" class="form-control" maxlength="15">
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger hapus-kontak">
                <i class="fas fa-times mr-1"></i> Hapus data ini
            </button>
        </div>
    </div>
</template>

@push('js')
<script>
    (function () {
        const list = document.getElementById('kontak-dihubungi-list');
        const template = document.getElementById('kontak-dihubungi-template');
        const addButton = document.getElementById('tambah-kontak');
        let nextIndex = list ? list.children.length : 0;

        if (!list || !template || !addButton) return;

        function refreshAddButton() {
            addButton.disabled = list.querySelectorAll('.kontak-dihubungi-item').length >= 4;
        }

        addButton.addEventListener('click', function () {
            if (list.querySelectorAll('.kontak-dihubungi-item').length >= 4) return;

            const item = template.content.firstElementChild.cloneNode(true);
            item.innerHTML = item.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
            list.appendChild(item);
            refreshAddButton();
        });

        list.addEventListener('click', function (event) {
            const removeButton = event.target.closest('.hapus-kontak');
            if (!removeButton) return;

            removeButton.closest('.kontak-dihubungi-item').remove();
            refreshAddButton();
        });

        refreshAddButton();
    })();
</script>
@endpush
@endunless
@endsection