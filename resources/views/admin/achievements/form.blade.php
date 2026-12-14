@extends('layouts.admin')
@php($editing = $achievement->exists)
@section('title', $editing ? 'Edit Prestasi' : 'Tambah Prestasi')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>{{ $editing ? 'Edit prestasi' : 'Tambah prestasi' }}</h1><p>Data prestasi ditampilkan dalam susunan card pada website.</p></div></div>
    <form class="form-card" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.achievements.update', $achievement) : route('admin.achievements.store') }}">@csrf @if($editing) @method('PUT') @endif
        <div class="form-stack">
            <label>Nama penghargaan<input name="title" value="{{ old('title', $achievement->title) }}" maxlength="180" required></label>
            <label>Deskripsi<textarea name="description" maxlength="10000" required>{{ old('description', $achievement->description) }}</textarea></label>
            <div class="form-grid"><label>Penyelenggara<input name="organizer" value="{{ old('organizer', $achievement->organizer) }}" maxlength="180"></label><label>Tanggal atau tahun<input name="date_label" value="{{ old('date_label', $achievement->date_label) }}" maxlength="100" placeholder="Juni 2025"></label></div>
            <label>Gambar dokumentasi / sertifikat<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><span class="help-text">JPG, PNG, atau WebP. Maksimal 5 MB.</span></label>
            @if ($achievement->image_path)<div class="current-image"><img src="{{ \App\Support\PortfolioImage::url($achievement->image_path) }}" alt="Dokumentasi saat ini"><span class="help-text">Gambar saat ini</span></div>@endif
            <label>Link informasi<input type="url" name="url" value="{{ old('url', $achievement->url) }}" maxlength="2048" placeholder="https://..."></label>
            <div class="form-grid"><label>Urutan tampil<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $achievement->sort_order ?? 0) }}" required></label><label class="check-row">Tampilkan di website<input type="hidden" name="is_visible" value="0"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $achievement->is_visible ?? true))></label></div>
            <div class="form-actions"><button class="button button-primary">Simpan prestasi</button><a class="button button-light" href="{{ route('admin.achievements.index') }}">Batal</a></div>
        </div>
    </form>
@endsection
