<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SIMLAB PENS Sumenep</title>
    <link rel="shortcut icon" href="{{ asset('images/logo/SIMLAB_logo1.png') }}" type="image/x-icon">
    <link rel="stylesheet" crossorigin href="{{ asset('mazer/compiled/css/app.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('mazer/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('mazer/compiled/css/auth.css') }}">
    <style>
        .has-pwd-toggle input[type="password"]::-ms-reveal,
        .has-pwd-toggle input[type="password"]::-ms-clear,
        .has-pwd-toggle input[type="text"]::-ms-reveal,
        .has-pwd-toggle input[type="text"]::-ms-clear {
            display: none;
        }

        .form-group.has-pwd-toggle .form-control.form-control-xl {
            padding-right: 3.25rem !important;
        }

        .form-group.has-pwd-toggle .form-control.is-invalid {
            background-image: none !important;
        }

        .auth-pwd-toggle {
            position: absolute;
            top: 0;
            right: 0.35rem;
            height: calc(3.5rem + 2px);
            width: 2.65rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: 0;
            padding: 0;
            color: #94a3b8;
            font-size: 1.25rem;
            cursor: pointer;
            z-index: 4;
            transition: color 0.15s ease;
        }

        .auth-pwd-toggle:hover,
        .auth-pwd-toggle:focus-visible {
            color: var(--bs-primary, #435ebe);
            outline: none;
        }

        .auth-pwd-toggle .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
    </style>
</head>

<body>
    <div id="auth">
        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    <div class="auth-logo mb-1">
                        <a href="{{ route('login') }}"><img src="{{ asset('images/logo/SIMLAB_logo.png') }}" alt="Logo"
                                style="width: 200px; height: 100px; object-fit: contain;"></a>
                    </div>
                    <h1 class="auth-title">Reset Password</h1>
                    <p class="auth-subtitle mb-5">Set up your new password below.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email" class="form-control form-control-xl" placeholder="Email"
                                name="email" value="{{ $email ?? old('email') }}" required readonly>
                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>

                        <div class="form-group position-relative has-icon-left has-pwd-toggle mb-4">
                            <input type="password" class="form-control form-control-xl" placeholder="New Password"
                                id="reset_password" name="password" required autofocus>
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <button type="button" class="auth-pwd-toggle" data-target="#reset_password"
                                aria-label="Tampilkan password" title="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <div class="form-group position-relative has-icon-left has-pwd-toggle mb-4">
                            <input type="password" class="form-control form-control-xl" placeholder="Confirm Password"
                                id="reset_password_confirmation" name="password_confirmation" required>
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <button type="button" class="auth-pwd-toggle" data-target="#reset_password_confirmation"
                                aria-label="Tampilkan konfirmasi password" title="Tampilkan konfirmasi password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-3">
                            Reset Password
                        </button>
                    </form>

                    <div class="text-center mt-5 text-lg fs-4">
                        <p class='text-gray-600'>Go back to <a href="{{ route('login') }}" class="font-bold">Log in</a>.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right">
                    <img src="{{ asset('images/illustrations/login0.png') }}" alt="Auth Image"
                        class="img-fluid fill-cover" style="height: 100%; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('mazer/assets/static/js/initTheme.js') }}"></script>
    <script>
        document.querySelectorAll('.auth-pwd-toggle').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const input = document.querySelector(this.dataset.target);
                const icon = this.querySelector('i');
                if (!input) return;

                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';

                if (icon) {
                    icon.classList.toggle('bi-eye', !show);
                    icon.classList.toggle('bi-eye-slash', show);
                }

                const label = show ? 'Sembunyikan password' : 'Tampilkan password';
                this.setAttribute('aria-label', label);
                this.setAttribute('title', label);
            });
        });
    </script>
</body>

</html>
