<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Studera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">
<div class="container" style="max-width: 460px;">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h1 class="h4 fw-bold mb-1">Buat Akun Studera</h1>
        <p class="text-secondary small mb-4">Mulai kelola semester, mata kuliah, dan tugasmu.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label small">Email Kampus / Pribadi</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label class="form-label small">Universitas</label>
                    <input type="text" name="university" value="{{ old('university') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Program Studi</label>
                    <input type="text" name="major" value="{{ old('major') }}" class="form-control">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small">Kata Sandi</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label small">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>

        <div class="text-center mt-3 small text-secondary">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>
</div>
</body>
</html>
