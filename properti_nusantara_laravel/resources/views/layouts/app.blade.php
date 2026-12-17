<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PropertiKu · Properti Nusantara')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --navy: #10243a;
            --navy-soft: #173d5b;
            --gold: #d9a441;
            --muted: #64748b;
        }
        body {
            background: #f5f7fa;
            color: #1e293b;
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main { flex: 1; }
        .navbar { background: var(--navy); }
        .brand { font-weight: 800; letter-spacing: .4px; color: #fff !important; }
        .brand span { color: var(--gold); }
        .hero {
            background: radial-gradient(circle at top right, rgba(217, 164, 65, 0.25), transparent 45%),
                        linear-gradient(125deg, var(--navy) 0%, var(--navy-soft) 100%);
            color: #fff;
            border-radius: 24px;
            padding: 48px 32px;
        }
        @media (max-width: 575.98px) {
            .hero { padding: 28px 18px; border-radius: 16px; }
        }
        .btn-gold { background: var(--gold); border: 0; color: #172638; font-weight: 700; }
        .btn-gold:hover { background: #c58d28; color: #fff; }
        .card { border: 0; border-radius: 16px; box-shadow: 0 8px 28px rgba(18, 36, 58, 0.06); }
        .property-img { height: 210px; object-fit: cover; border-radius: 16px 16px 0 0; background: #e2e8f0; }
        .stat { border-left: 4px solid var(--gold); }
        .muted { color: var(--muted); }
        .footer { background: var(--navy); color: #dce4ec; }
        .nav-link.active { color: var(--gold) !important; font-weight: 600; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('home') }}">PROPERTI<span>KU</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('smart-matching.*') ? 'active' : '' }}" href="{{ route('smart-matching.index') }}">
                        <i class="bi bi-stars me-1"></i>Smart Matching
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-grid me-1"></i>Kelola Data
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.properti.index') }}">Properti</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.kategori.index') }}">Kategori</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.lokasi.index') }}">Lokasi</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.agen.index') }}">Agen &amp; Pengguna</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.survei.index') }}">Pengajuan Survei</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.transaksi.index') }}">Transaksi</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                <i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('favorites.*') ? 'active' : '' }}" href="{{ route('favorites.index') }}">
                                <i class="bi bi-heart me-1"></i>Favorit Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('inquiries.*') ? 'active' : '' }}" href="{{ route('inquiries.index') }}">
                                <i class="bi bi-calendar-check me-1"></i>Survei Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.user') ? 'active' : '' }}" href="{{ route('reports.user') }}">
                                <i class="bi bi-journal-text me-1"></i>Ringkasan
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                @auth
                    <li class="nav-item">
                        <span class="badge text-bg-secondary">{{ strtoupper(auth()->user()->role) }}</span>
                        <span class="text-white-50 small ms-1 d-none d-xl-inline">{{ auth()->user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-gold btn-sm px-3" href="{{ route('register') }}">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer mt-5 py-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><b>PROPERTIKU · PROPERTI NUSANTARA</b> · Temukan ruang untuk cerita baru.</span>
        <small>© {{ date('Y') }} PropertiKu</small>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
