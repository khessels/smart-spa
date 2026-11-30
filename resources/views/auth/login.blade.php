<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@c(['key' => 'login.title', 'mimetype' => 'text/text', 'page' => $page, 'default' => 'Log in | Smart Spa'])</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #edf7f1 0%, #f8faf9 55%, #e6f1ec 100%); }
        .login-card { max-width: 440px; border: 0; border-radius: 1.25rem; }
        .brand-mark { width: 48px; height: 48px; border-radius: 14px; background: #157347; }
    </style>
</head>
<body class="d-flex align-items-center">
    <main class="container py-5">
        <div class="card login-card mx-auto shadow p-4 p-md-5">
            <a class="text-decoration-none text-dark d-inline-flex align-items-center gap-3 mb-4" href="{{ route('welcome') }}">
                <span class="brand-mark d-inline-flex align-items-center justify-content-center text-white fw-bold">S</span>
                <span class="h5 mb-0">Smart Spa</span>
            </a>

            <h1 class="h3 fw-bold mb-2">
                @c(['key' => 'login.heading', 'mimetype' => 'text/text', 'page' => $page, 'default' => 'Welcome back'])
            </h1>
            <p class="text-secondary mb-4">Sign in to continue to your workspace.</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input
                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                        autofocus
                    >
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input
                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" id="remember" name="remember" type="checkbox">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <button class="btn btn-success btn-lg w-100" type="submit">Log in</button>
            </form>
        </div>
    </main>
</body>
</html>
