@extends('layouts.admin')
@php($editing = $skill->exists)
@section('title', $editing ? 'Edit Skill' : 'Tambah Skill')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>{{ $editing ? 'Edit skill' : 'Tambah skill' }}</h1><p>Nama, kategori, ikon Font Awesome, dan urutan tampilan.</p></div></div>
    <form class="form-card" method="POST" action="{{ $editing ? route('admin.skills.update', $skill) : route('admin.skills.store') }}">@csrf @if($editing) @method('PUT') @endif
        <div class="form-stack">
            <label>Nama skill<input name="name" value="{{ old('name', $skill->name) }}" required maxlength="100"></label>
            <div class="form-grid"><label>Kategori<input name="category" value="{{ old('category', $skill->category) }}" maxlength="100"></label><label>Ikon CSS<input name="icon_class" value="{{ old('icon_class', $skill->icon_class ?: 'fas fa-code') }}" required maxlength="100"><span class="help-text">Contoh: fab fa-laravel</span></label></div>
            <div class="form-grid"><label>Urutan tampil<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $skill->sort_order ?? 0) }}" required></label><label class="check-row">Tampilkan di website<input type="hidden" name="is_visible" value="0"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $skill->is_visible ?? true))></label></div>
            <div class="form-actions"><button class="button button-primary">Simpan skill</button><a class="button button-light" href="{{ route('admin.skills.index') }}">Batal</a></div>
        </div>
    </form>
@endsection
