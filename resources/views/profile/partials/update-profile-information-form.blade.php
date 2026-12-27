<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    @if(session('status') === 'profile-updated')
        <div class="alert alert-success">Profil akun berhasil diperbarui.</div>
    @endif

    <div class="form-group">
        <label for="name">Nama akun</label>
        <input id="name" name="name" type="text"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name) }}" maxlength="255" required autocomplete="name">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email) }}" maxlength="255" required autocomplete="email">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="foto_profil">Foto profil</label>
        <div class="d-flex align-items-center mb-2">
            <img id="foto-profil-preview"
                 src="{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : asset('assets/img/avatar/avatar-1.png') }}"
                 alt="Foto profil akun" class="rounded-circle mr-3"
                 width="72" height="72" style="object-fit:cover;">
            <span class="text-muted small">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
        </div>
        <input id="foto_profil" name="foto_profil" type="file"
               class="form-control-file @error('foto_profil') is-invalid @enderror"
               accept=".jpg,.jpeg,.png,.webp">
        @error('foto_profil')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save mr-1"></i> Simpan Profil Akun
    </button>
</form>

@push('js')
<script>
    document.getElementById('foto_profil').addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            document.getElementById('foto-profil-preview').src = URL.createObjectURL(file);
        }
    });
</script>
@endpush
