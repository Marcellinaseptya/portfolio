@extends('layouts.admin')
@section('title', 'Projek')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>Projek</h1><p>Kelola deskripsi, gambar, teknologi, dan tautan projek.</p></div><a class="button button-primary" href="{{ route('admin.projects.create') }}">+ Tambah projek</a></div>
    <div class="table-wrap"><table><thead><tr><th>Projek</th><th>Teknologi</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($projects as $project)<tr><td><div class="table-title">{{ $project->title }}</div><div class="table-sub">{{ \Illuminate\Support\Str::limit($project->description, 90) }}</div></td><td>{{ $project->technologies->pluck('name')->join(', ') ?: '—' }}</td><td>{{ $project->sort_order }}</td><td><span class="status-pill {{ $project->is_visible ? '' : 'hidden' }}">{{ $project->is_visible ? 'Tampil' : 'Disembunyikan' }}</span></td><td><div class="row-actions"><a class="button button-light button-small" href="{{ route('admin.projects.edit', $project) }}">Edit</a><form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Hapus projek ini?')">@csrf @method('DELETE')<button class="button button-danger button-small">Hapus</button></form></div></td></tr>
        @empty<tr><td colspan="5" class="empty-state">Belum ada projek.</td></tr>@endforelse
    </tbody></table></div>{{ $projects->links() }}
@endsection
