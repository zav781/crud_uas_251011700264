<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Agenda Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 20px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>

<div class="card login-card bg-white p-4 p-md-5">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width:60px;height:60px;">
            <i class="bi bi-shield-lock-fill fs-3"></i>
        </div>
        <h4 class="fw-bold mb-1">Login Admin</h4>
        <p class="text-muted small mb-0">Masuk untuk mengelola Data Agenda Kegiatan</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2 small rounded-3">
            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold small">Username atau Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" placeholder="admin atau admin@unpam.ac.id" autofocus>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold small">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3 mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
        </button>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Utama
            </a>
        </div>
    </form>

    <div class="mt-4 pt-3 border-top text-center">
        <div class="small text-muted mb-1"><strong>Akun Demo Penguji:</strong></div>
        <div class="small text-secondary">Username: <code>admin</code> / Email: <code>admin@unpam.ac.id</code></div>
        <div class="small text-secondary">Password: <code>admin123</code></div>
    </div>
</div>

</body>
</html>
