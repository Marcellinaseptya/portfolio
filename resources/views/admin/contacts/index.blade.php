@extends('layouts.admin')
@section('title', 'Kontak')
@section('content')
    <div class="page-heading"><div><div class="eyebrow">KONTEN WEBSITE</div><h1>Kontak</h1><p>Atur email, LinkedIn, GitHub, WhatsApp, dan tautan lainnya.</p></div><a class="button button-primary" href="{{ route('admin.contacts.create') }}">+ Tambah kontak</a></div>
    <div class="table-wrap"><table><thead><tr><th>Label</th><th>Informasi</th><th>Tautan</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($contacts as $contact)<tr><td class="table-title">{{ $contact->label }}</td><td>{{ $contact->value }}</td><td>{{ \Illuminate\Support\Str::limit($contact->url, 35) }}</td><td>{{ $contact->sort_order }}</td><td><span class="status-pill {{ $contact->is_visible ? '' : 'hidden' }}">{{ $contact->is_visible ? 'Tampil' : 'Disembunyikan' }}</span></td><td><div class="row-actions"><a class="button button-light button-small" href="{{ route('admin.contacts.edit', $contact) }}">Edit</a><form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" onsubmit="return confirm('Hapus kontak ini?')">@csrf @method('DELETE')<button class="button button-danger button-small">Hapus</button></form></div></td></tr>
        @empty<tr><td colspan="6" class="empty-state">Belum ada informasi kontak.</td></tr>@endforelse
    </tbody></table></div>{{ $contacts->links() }}
@endsection
