@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONFIGURASI WEBSITE</div><h1>Pengaturan website</h1><p>Kelola judul, deskripsi mesin pencari, dan teks footer.</p></div></div>
    <form class="form-card" method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
        <div class="form-stack">
            <label>Judul website<input name="site_title" value="{{ old('site_title', $settings['site_title'] ?? '') }}" maxlength="120" required></label>
            <label>Deskripsi website<textarea name="site_description" maxlength="500" required>{{ old('site_description', $settings['site_description'] ?? '') }}</textarea><span class="help-text">Digunakan pada metadata halaman publik.</span></label>
            <label>Teks footer<input name="footer_text" value="{{ old('footer_text', $settings['footer_text'] ?? '') }}" maxlength="255" required></label>
            <div class="form-actions"><button class="button button-primary">Simpan pengaturan</button></div>
        </div>
    </form>
@endsection
