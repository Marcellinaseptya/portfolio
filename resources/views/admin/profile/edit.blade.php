@extends('layouts.admin')

@section('title', 'Manajemen Profil')

@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>Manajemen Profil</h1><p>Informasi yang ditampilkan pada bagian hero dan tentang saya.</p></div></div>
    <form class="form-card" method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-stack">
            <label>Nama<input name="name" value="{{ old('name', $profile->name) }}" required maxlength="120"></label>
            <label>Profesi / deskripsi hero<input name="hero_description" value="{{ old('hero_description', $profile->hero_description) }}" required maxlength="255"></label>
            <label>Deskripsi tentang saya<textarea name="about_description" required maxlength="10000">{{ old('about_description', $profile->about_description) }}</textarea></label>
            <label>Foto profil<input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp"><span class="help-text">JPG, PNG, atau WebP. Maksimal 5 MB.</span></label>
            @if ($profile->hero_image)<div class="current-image"><img src="{{ \App\Support\PortfolioImage::url($profile->hero_image) }}" alt="Foto profil saat ini"><span class="help-text">Foto saat ini</span></div>@endif
            <div class="form-actions"><button class="button button-primary" type="submit">Simpan profil</button><a class="button button-light" href="{{ route('admin.dashboard') }}">Batal</a></div>
        </div>
    </form>
@endsection
