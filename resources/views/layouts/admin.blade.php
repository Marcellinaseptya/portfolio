<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') · Portfolio</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-shell">
    <aside class="sidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">P</span><span>Portfolio<small>CONTENT STUDIO</small></span></a>
        <div class="sidebar-label">WORKSPACE</div>
        <nav class="side-nav">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])><span>⌂</span> Dashboard</a>
            <a href="{{ route('admin.profile.edit') }}" @class(['active' => request()->routeIs('admin.profile.*')])><span>◉</span> Profil</a>
            <a href="{{ route('admin.skills.index') }}" @class(['active' => request()->routeIs('admin.skills.*')])><span>✳</span> Skills</a>
            <a href="{{ route('admin.projects.index') }}" @class(['active' => request()->routeIs('admin.projects.*')])><span>▧</span> Projek</a>
            <a href="{{ route('admin.achievements.index') }}" @class(['active' => request()->routeIs('admin.achievements.*')])><span>✦</span> Prestasi</a>
            <a href="{{ route('admin.contacts.index') }}" @class(['active' => request()->routeIs('admin.contacts.*')])><span>⌕</span> Kontak</a>
            <a href="{{ route('admin.settings.edit') }}" @class(['active' => request()->routeIs('admin.settings.*')])><span>⚙</span> Pengaturan</a>
        </nav>
        <div class="sidebar-bottom">
            <a class="public-link" href="{{ route('portfolio.index') }}" target="_blank" rel="noopener">↗ Lihat website</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="logout-link" type="submit">↪ Keluar</button></form>
        </div>
    </aside>
    <main class="admin-main">
        <header class="topbar"><div class="eyebrow">PORTFOLIO CMS</div><div class="admin-user"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}</span></div></header>
        <div class="page-content">
            @if (session('status')) <div class="notice">{{ session('status') }}</div> @endif
            @if ($errors->any()) <div class="notice notice-error">Periksa kembali isian formulir. {{ $errors->first() }}</div> @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
