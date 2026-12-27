<p class="text-muted">Masukkan kata sandi saat ini untuk mengatur kata sandi baru.</p>

@if(session('status') === 'password-updated')
    <div class="alert alert-success">Kata sandi berhasil diperbarui.</div>
@endif

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="current_password">Kata sandi saat ini</label>
        <input id="current_password" name="current_password" type="password"
               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
               autocomplete="current-password" required>
        @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="password">Kata sandi baru</label>
        <input id="password" name="password" type="password"
               class="form-control @error('password', 'updatePassword') is-invalid @enderror"
               autocomplete="new-password" required>
        @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Konfirmasi kata sandi baru</label>
        <input id="password_confirmation" name="password_confirmation" type="password"
               class="form-control" autocomplete="new-password" required>
    </div>

    <button type="submit" class="btn btn-outline-primary">
        <i class="fas fa-key mr-1"></i> Ganti Kata Sandi
    </button>
</form>
