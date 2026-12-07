<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Angel - Sistem Inventori Kaos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; color: #111; }
        .navbar-bw { background-color: #000000 !important; border-bottom: 1px solid #222; }
        .card-bw { border: 2px solid #222222; border-radius: 8px; background: #fff; }
        .card-header-bw { background-color: #1a1a1a; color: #ffffff; font-weight: 600; }
        .btn-bw { background-color: #000000; color: #ffffff; border: 1px solid #000000; }
        .btn-bw:hover { background-color: #333333; color: #ffffff; }
        .logo-navbar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #fff; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bw mb-4 no-print">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo-blackangel.jpeg') }}" alt="Logo Black Angel" class="logo-navbar">
                <span>Black Angel Warehouse</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active fw-bold' : '' }}" href="{{ route('transactions.index') }}">Transaksi & Laporan</a>
                    </li>
                    @if(auth()->user()->role === 'storage_management')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold' : '' }}" href="{{ route('products.index') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('stores.*') ? 'active fw-bold' : '' }}" href="{{ route('stores.index') }}">Toko</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('vendors.*') ? 'active fw-bold' : '' }}" href="{{ route('vendors.index') }}">Vendor</a></li>
                    @endif
                </ul>
                <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center">
                    @csrf
                    <span class="navbar-text text-white me-3 small">
                        {{ auth()->user()->name }} ({{ auth()->user()->role === 'storage_management' ? 'admin' : 'Owner' }})
                    </span>
                    <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-dark border-dark">{{ session('success') }}</div>
        @endif
        @if($errors->has('status'))
            <div class="alert alert-danger">{{ $errors->first('status') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>