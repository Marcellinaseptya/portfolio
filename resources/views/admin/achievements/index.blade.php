@extends('layouts.admin')
@section('title', 'Prestasi')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>Prestasi &amp; Penghargaan</h1><p>Kelola penghargaan, dokumentasi, penyelenggara, dan tautan.</p></div><a class="button button-primary" href="{{ route('admin.achievements.create') }}">+ Tambah prestasi</a></div>
    <div class="table-wrap"><table><thead><tr><th>Prestasi</th><th>Penyelenggara</th><th>Tahun / tanggal</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($achievements as $achievement)<tr><td><div class="table-title">{{ $achievement->title }}</div><div class="table-sub">{{ \Illuminate\Support\Str::limit($achievement->description, 80) }}</div></td><td>{{ $achievement->organizer ?: '—' }}</td><td>{{ $achievement->date_label ?: '—' }}</td><td>{{ $achievement->sort_order }}</td><td><span class="status-pill {{ $achievement->is_visible ? '' : 'hidden' }}">{{ $achievement->is_visible ? 'Tampil' : 'Disembunyikan' }}</span></td><td><div class="row-actions"><a class="button button-light button-small" href="{{ route('admin.achievements.edit', $achievement) }}">Edit</a><form method="POST" action="{{ route('admin.achievements.destroy', $achievement) }}" onsubmit="return confirm('Hapus prestasi ini?')">@csrf @method('DELETE')<button class="button button-danger button-small">Hapus</button></form></div></td></tr>
        @empty<tr><td colspan="6" class="empty-state">Belum ada prestasi.</td></tr>@endforelse
    </tbody></table></div>{{ $achievements->links() }}
@endsection
