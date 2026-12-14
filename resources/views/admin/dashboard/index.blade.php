@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="page-heading"><div><div class="eyebrow">RINGKASAN WEBSITE</div><h1>Dashboard</h1><p>Kelola konten portofolio Anda dari satu tempat.</p></div><a class="button button-primary" href="{{ route('portfolio.index') }}" target="_blank" rel="noopener">Lihat website ↗</a></div>
    <div class="stats-grid">
        <article class="stat-card"><span>Total projek</span><strong>{{ $projectCount }}</strong></article>
        <article class="stat-card"><span>Total skills</span><strong>{{ $skillCount }}</strong></article>
        <article class="stat-card"><span>Total prestasi</span><strong>{{ $achievementCount }}</strong></article>
    </div>
    <section class="panel"><h2>Informasi profil</h2>
        @if ($profile)
            <div class="profile-summary"><img src="{{ \App\Support\PortfolioImage::url($profile->hero_image) }}" alt="Foto profil"><div><strong>{{ $profile->name }}</strong><p>{{ $profile->hero_description }}</p><a class="back-link" href="{{ route('admin.profile.edit') }}">Ubah profil →</a></div></div>
        @else
            <p class="muted">Profil belum tersedia. <a class="back-link" href="{{ route('admin.profile.edit') }}">Lengkapi profil →</a></p>
        @endif
    </section>
    <section class="panel" style="margin-top:18px"><h2>Akses cepat</h2><div class="form-actions"><a class="button button-light" href="{{ route('admin.projects.create') }}">+ Projek</a><a class="button button-light" href="{{ route('admin.skills.create') }}">+ Skill</a><a class="button button-light" href="{{ route('admin.achievements.create') }}">+ Prestasi</a></div></section>
@endsection
