@extends('layouts.app')
@section('title', 'Profil Akun')

@section('content')
<div class="section-header">
    <h1>Profil Akun</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item active">Profil Akun</div>
    </div>
</div>

<p class="text-muted mb-4">Kelola nama, email, foto profil, dan kata sandi akun. Perubahan ini tidak mengubah biodata pendaftaran.</p>

<div class="card">
    <div class="card-header">
        <h4><i class="fas fa-user-cog mr-2 text-primary"></i>Informasi Akun</h4>
    </div>
    <div class="card-body">
        @include('profile.partials.update-profile-information-form')
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4><i class="fas fa-lock mr-2 text-primary"></i>Ganti Kata Sandi</h4>
    </div>
    <div class="card-body">
        @include('profile.partials.update-password-form')
    </div>
</div>
@endsection
