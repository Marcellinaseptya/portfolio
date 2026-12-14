@extends('layouts.admin')
@php($editing = $project->exists)
@section('title', $editing ? 'Edit Projek' : 'Tambah Projek')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>{{ $editing ? 'Edit projek' : 'Tambah projek' }}</h1><p>Informasi ini akan ditampilkan pada bagian Projek Portofolio.</p></div></div>
    <form class="form-card" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}">@csrf @if($editing) @method('PUT') @endif
        <div class="form-stack">
            <label>Nama projek<input name="title" value="{{ old('title', $project->title) }}" maxlength="180" required></label>
            <label>Deskripsi<textarea name="description" maxlength="10000" required>{{ old('description', $project->description) }}</textarea></label>
            <label>Teknologi<span class="help-text">Pisahkan dengan koma atau baris baru.</span><textarea name="technologies" maxlength="2000">{{ old('technologies', $project->exists ? $project->technologies->pluck('name')->join("\n") : '') }}</textarea></label>
            <label>Thumbnail<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><span class="help-text">JPG, PNG, atau WebP. Maksimal 5 MB.</span></label>
            @if ($project->image_path)<div class="current-image"><img src="{{ \App\Support\PortfolioImage::url($project->image_path) }}" alt="Thumbnail saat ini"><span class="help-text">Gambar saat ini</span></div>@endif
            <div class="form-grid"><label>Link GitHub<input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" maxlength="2048" placeholder="https://github.com/..."></label><label>Link demo<input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" maxlength="2048" placeholder="https://..."></label></div>
            <div class="form-grid"><label>Urutan tampil<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" required></label><label class="check-row">Tampilkan di website<input type="hidden" name="is_visible" value="0"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $project->is_visible ?? true))></label></div>
            <div class="form-actions"><button class="button button-primary">Simpan projek</button><a class="button button-light" href="{{ route('admin.projects.index') }}">Batal</a></div>
        </div>
    </form>
@endsection
