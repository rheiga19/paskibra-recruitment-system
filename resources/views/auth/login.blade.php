@push('css')
<style>
    .login-intro {
        margin-bottom: 26px;
    }

    .login-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: #ff6b6b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .login-eyebrow::before {
        width: 18px;
        height: 2px;
        background: currentColor;
        content: "";
    }

    .login-heading {
        margin: 0 0 6px;
        color: var(--teks-utama);
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -.4px;
    }

    .login-description {
        margin: 0;
        color: var(--teks-redup);
        font-size: 13px;
        line-height: 1.6;
    }

    .login-form .form-group {
        margin-bottom: 20px;
    }

    .login-form .form-group > label {
        margin-bottom: 8px;
    }

    .login-input-wrap {
        position: relative;
        width: 100%;
    }

    .login-input-wrap > .login-field-icon {
        position: absolute;
        top: 50%;
        left: 14px;
        z-index: 2;
        color: var(--teks-redup);
        font-size: 14px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .login-form .login-input-wrap .form-control:not(.form-control-sm):not(.form-control-lg) {
        display: block;
        width: 100%;
        min-width: 0;
        height: 48px;
        padding: 10px 14px 10px 46px;
        font-size: 14px;
    }

    .login-form .login-input-wrap--password .form-control:not(.form-control-sm):not(.form-control-lg) {
        padding-right: 46px;
    }

    .login-input-wrap .form-control.is-invalid {
        background-image: none;
    }

    .login-input-wrap .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(204, 0, 0, .15) !important;
    }

    .login-form .invalid-feedback {
        margin-top: 6px;
        overflow-wrap: anywhere;
    }

    .login-input-wrap .toggle-password {
        position: absolute;
        top: 50%;
        right: 7px;
        z-index: 3;
        width: 34px;
        height: 34px;
        padding: 0;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: var(--teks-redup);
        transform: translateY(-50%);
    }

    .login-input-wrap .toggle-password:hover,
    .login-input-wrap .toggle-password:focus {
        background: rgba(156, 163, 175, .12);
        color: var(--teks-utama);
        box-shadow: none;
    }

    .login-input-wrap .toggle-password:focus-visible {
        outline: 2px solid var(--merah);
        outline-offset: 1px;
    }

    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 2px 0 22px;
    }

    .login-options .custom-control {
        min-height: 1.25rem;
    }

    .login-options .custom-control-label {
        cursor: pointer;
    }

    .login-forgot {
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .login-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        font-size: 14px;
    }

    .login-register {
        margin: 20px 0 0;
        color: var(--teks-redup);
        font-size: 13px;
        text-align: center;
    }

    .login-register a {
        margin-left: 4px;
        font-weight: 700;
    }

    .login-alert {
        margin-bottom: 20px;
    }

    @media (max-width: 575px) {
        .login-heading {
            font-size: 22px;
        }

        .login-form .form-group {
            margin-bottom: 18px;
        }

        .login-form .login-input-wrap .form-control:not(.form-control-sm):not(.form-control-lg) {
            height: 48px;
            font-size: 16px;
        }

        .login-options {
            flex-wrap: wrap;
            row-gap: 12px;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 360px) {
        .login-options {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

<x-guest-layout>
    @if (session('status'))
        <div class="alert alert-success login-alert" role="status">
            <i class="fas fa-check-circle mr-1" aria-hidden="true"></i>
            {{ session('status') }}
        </div>
    @endif

    <div class="login-intro">
        <div class="login-eyebrow">Portal Peserta</div>
        <h1 class="login-heading">Masuk ke akun Anda</h1>
        <p class="login-description">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <div class="login-input-wrap">
                <i class="fas fa-envelope login-field-icon" aria-hidden="true"></i>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com"
                       required autofocus autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Kata sandi</label>
            <div class="login-input-wrap login-input-wrap--password">
                <i class="fas fa-lock login-field-icon" aria-hidden="true"></i>
                <input id="password"
                       type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan kata sandi"
                       required autocomplete="current-password">
                <button type="button"
                        class="toggle-password"
                        data-target="#password"
                        aria-label="Tampilkan kata sandi">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="login-options">
            <div class="custom-control custom-checkbox">
                <input type="checkbox"
                       name="remember"
                       id="remember_me"
                       class="custom-control-input"
                       value="1"
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="custom-control-label" for="remember_me">Ingat saya</label>
            </div>
            <a href="{{ route('password.request') }}" class="login-forgot">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block login-submit">
            <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
            Masuk
        </button>
    </form>

    <p class="login-register">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>

    @push('js')
    <script>
        document.querySelectorAll('.toggle-password').forEach(function (button) {
            button.addEventListener('click', function () {
                const target = document.querySelector(this.dataset.target);
                const icon = this.querySelector('i');
                const showingPassword = target.type === 'password';

                target.type = showingPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !showingPassword);
                icon.classList.toggle('fa-eye-slash', showingPassword);
                this.setAttribute('aria-label', showingPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>
    @endpush
</x-guest-layout>
