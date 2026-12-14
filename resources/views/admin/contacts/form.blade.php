@extends('layouts.admin')
@php($editing = $contact->exists)
@section('title', $editing ? 'Edit Kontak' : 'Tambah Kontak')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>{{ $editing ? 'Edit kontak' : 'Tambah kontak' }}</h1><p>Gunakan awalan https://, mailto:, atau tel: pada tautan.</p></div></div>
    <form class="form-card" method="POST" action="{{ $editing ? route('admin.contacts.update', $contact) : route('admin.contacts.store') }}">@csrf @if($editing) @method('PUT') @endif
        <div class="form-stack">
            <div class="form-grid"><label>Label<input name="label" value="{{ old('label', $contact->label) }}" maxlength="100" required></label><label>Informasi yang ditampilkan<input name="value" value="{{ old('value', $contact->value) }}" maxlength="255" required></label></div>
            <div class="form-grid"><label>Tautan<input name="url" value="{{ old('url', $contact->url) }}" maxlength="2048" required placeholder="mailto:nama@email.com"></label><label>Ikon CSS<input name="icon_class" value="{{ old('icon_class', $contact->icon_class ?: 'fas fa-link') }}" maxlength="100" required><span class="help-text">Contoh: fab fa-linkedin</span></label></div>
            <div class="form-grid"><label>Urutan tampil<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $contact->sort_order ?? 0) }}" required></label><label class="check-row">Tampilkan di website<input type="hidden" name="is_visible" value="0"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $contact->is_visible ?? true))></label></div>
            <div class="form-actions"><button class="button button-primary">Simpan kontak</button><a class="button button-light" href="{{ route('admin.contacts.index') }}">Batal</a></div>
        </div>
    </form>
@endsection
