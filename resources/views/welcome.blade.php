<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@c(['key' => 'welcome.title', 'mimetype' => 'text/text', 'page' => $page, 'default' => 'Smart Spa'])</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { min-height: 100vh; background: #f4f7f6; }
        .welcome-shell { min-height: 100vh; }
        .brand-mark { width: 44px; height: 44px; border-radius: 14px; background: #157347; }
        .hero-card { border: 0; border-radius: 1.5rem; background: linear-gradient(135deg, #ffffff 0%, #edf7f1 100%); }
        .role-card { border: 1px solid #e3ebe7; border-radius: 1rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('welcome') }}">
                <span class="brand-mark d-inline-flex align-items-center justify-content-center text-white">S</span>
                <span>Smart Spa</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                @auth
                    <span class="text-secondary d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary" type="submit">Log out</button>
                    </form>
                @else
                    <a class="btn btn-success px-4" href="{{ route('login') }}">Log in</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="welcome-shell d-flex align-items-center">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="card hero-card shadow-sm p-4 p-md-5">
                        <span class="badge text-bg-success mb-3">Welcome</span>
                        <h1 class="display-5 fw-bold mb-3">
                            @c(['key' => 'welcome.hero.title', 'mimetype' => 'text/text', 'page' => $page, 'default' => 'Manage your spa operations with confidence'])
                        </h1>
                        <p class="lead text-secondary mb-4">
                            @c(['key' => 'welcome.hero.description', 'mimetype' => 'text/text', 'page' => $page, 'default' => 'One place for product status, site management, customer services, and installation operations.'])
                        </p>
                        @auth
                            <a class="btn btn-success btn-lg" href="#workspace">Open workspace</a>
                        @else
                            <a class="btn btn-success btn-lg" href="{{ route('login') }}">Continue to login</a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-5" id="workspace">
                    <div class="card role-card p-4 shadow-sm">
                        @auth
                            <h2 class="h4 mb-3">Your access</h2>
                            @forelse (auth()->user()->getRoleNames() as $role)
                                <span class="badge text-bg-light border text-dark mb-3 me-1">{{ $role }}</span>
                            @empty
                                <span class="badge text-bg-light border text-dark mb-3">No role assigned</span>
                            @endforelse
                            <div class="d-grid gap-2">
                                @can('manage products')
                                    <a class="btn btn-outline-success" href="#">Manage products</a>
                                @endcan
                                @can('manage users')
                                    <a class="btn btn-outline-success" href="#">Manage users</a>
                                @endcan
                                @can('cms')
                                    <a class="btn btn-outline-success" href="/cms">Open CMS</a>
                                @endcan
                            </div>
                        @else
                            <h2 class="h4 mb-3">Choose your workspace</h2>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item px-0">Spa operations</div>
                                <div class="list-group-item px-0">Site operations</div>
                                <div class="list-group-item px-0">Reseller operations</div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

