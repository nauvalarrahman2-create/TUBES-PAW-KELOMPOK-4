<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Black Angel Warehouse') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f4; }
        .login-card { max-width: 420px; width: 100%; border: 2px solid #000; border-radius: 10px; background: #fff; }
        button, input[type="submit"] { background-color: #000 !important; color: #fff !important; border: none !important; padding: 8px 18px; border-radius: 5px; }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; margin-top: 4px; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="login-card p-4 shadow-sm">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-blackangel.jpeg') }}" alt="Logo Black Angel" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid #000;">
            <h5 class="fw-bold mt-2 mb-0">Black Angel Warehouse</h5>
            <small class="text-muted">Sistem Manajemen Inventori Kaos</small>
        </div>

        {{ $slot }}
    </div>
</body>
</html>