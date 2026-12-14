<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login · Portfolio</title><link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="admin-brand login-brand" href="{{ route('portfolio.index') }}"><span class="brand-mark">P</span><span>Portfolio<small>CONTENT STUDIO</small></span></a>
        <p class="eyebrow">AREA ADMIN</p><h1>Selamat datang kembali</h1><p class="muted">Masuk untuk mengelola konten portofolio Anda.</p>
        @if ($errors->any()) <div class="notice notice-error">Email atau kata sandi tidak valid.</div> @endif
        <form method="POST" action="{{ route('admin.login.store') }}" class="form-stack">
            @csrf
            <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></label>
            <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
            <label class="check-row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="button button-primary button-wide" type="submit">Masuk ke dashboard</button>
        </form>
        <a class="back-link" href="{{ route('portfolio.index') }}">← Kembali ke website</a>
    </main>
</body>
</html>
