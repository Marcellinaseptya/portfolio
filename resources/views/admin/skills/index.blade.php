@extends('layouts.admin')
@section('title', 'Skills')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>Skills</h1><p>Atur kemampuan dan urutan tampil pada bagian Tentang Saya.</p></div><a class="button button-primary" href="{{ route('admin.skills.create') }}">+ Tambah skill</a></div>
    <div class="table-wrap"><table><thead><tr><th>Nama skill</th><th>Kategori</th><th>Ikon</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($skills as $skill)<tr><td class="table-title">{{ $skill->name }}</td><td>{{ $skill->category ?: '—' }}</td><td>{{ $skill->icon_class }}</td><td>{{ $skill->sort_order }}</td><td><span class="status-pill {{ $skill->is_visible ? '' : 'hidden' }}">{{ $skill->is_visible ? 'Tampil' : 'Disembunyikan' }}</span></td><td><div class="row-actions"><a class="button button-light button-small" href="{{ route('admin.skills.edit', $skill) }}">Edit</a><form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Hapus skill ini?')">@csrf @method('DELETE')<button class="button button-danger button-small">Hapus</button></form></div></td></tr>
        @empty<tr><td colspan="6" class="empty-state">Belum ada skill.</td></tr>@endforelse
    </tbody></table></div>{{ $skills->links() }}
@endsection
