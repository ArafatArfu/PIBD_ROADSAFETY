<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta name="robots" content="noindex, nofollow">

    <title>Admin Login | PI-BD</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="admin-login-body">
    <main class="admin-login-wrapper">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100 py-5">
                <div class="col-md-8 col-lg-5 col-xl-4">
                    <div class="admin-login-card">
                        <div class="text-center mb-4">
                            <a
                                href="{{ route('home') }}"
                                class="admin-login-logo"
                            >
                                PI
                            </a>

                            <h1 class="h3 fw-bold mt-3 mb-1">
                                Administration Panel
                            </h1>

                            <p class="text-muted mb-0">
                                Sign in using your authorized admin account.
                            </p>
                        </div>

                        @if(session('success'))
                            <div
                                class="alert alert-success"
                                role="alert"
                            >
                                <i class="bi bi-check-circle me-1"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div
                                class="alert alert-danger"
                                role="alert"
                            >
                                <i class="bi bi-exclamation-circle me-1"></i>

                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form
                            method="POST"
                            action="{{ route('admin.login.store') }}"
                            novalidate
                        >
                            @csrf

                            <div class="mb-3">
                                <label
                                    for="email"
                                    class="form-label fw-semibold"
                                >
                                    Email Address
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="admin@pibd.org"
                                        autocomplete="email"
                                        required
                                        autofocus
                                    >
                                </div>

                                @error('email')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label
                                    for="password"
                                    class="form-label fw-semibold"
                                >
                                    Password
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary"
                                        id="toggleAdminPassword"
                                        aria-label="Show or hide password"
                                    >
                                        <i
                                            class="bi bi-eye"
                                            id="toggleAdminPasswordIcon"
                                        ></i>
                                    </button>
                                </div>

                                @error('password')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-check mb-4">
                                <input
                                    type="checkbox"
                                    id="remember"
                                    name="remember"
                                    value="1"
                                    class="form-check-input"
                                    @checked(old('remember'))
                                >

                                <label
                                    for="remember"
                                    class="form-check-label"
                                >
                                    Keep me signed in
                                </label>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-pibd-primary w-100 py-2"
                            >
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Sign In
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <a
                                href="{{ route('home') }}"
                                class="text-muted"
                            >
                                <i class="bi bi-arrow-left me-1"></i>
                                Return to PI-BD Website
                            </a>
                        </div>
                    </div>

                    <p class="text-center text-muted small mt-3 mb-0">
                        This area is restricted to authorized PI-BD
                        administrators only.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById(
                'toggleAdminPassword'
            );

            const password = document.getElementById('password');

            const icon = document.getElementById(
                'toggleAdminPasswordIcon'
            );

            if (! button || ! password || ! icon) {
                return;
            }

            button.addEventListener('click', function () {
                const isPassword =
                    password.getAttribute('type') === 'password';

                password.setAttribute(
                    'type',
                    isPassword ? 'text' : 'password'
                );

                icon.classList.toggle('bi-eye', ! isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            });
        });
    </script>
</body>
</html>