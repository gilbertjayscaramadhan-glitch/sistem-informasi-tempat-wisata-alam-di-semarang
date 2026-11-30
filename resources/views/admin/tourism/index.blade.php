@extends('layouts.admin')

@section('title', 'Data wisata')
@section('breadcrumb', 'Data wisata')

@section('content')
    <div class="admin-page-heading">
        <div><div class="eyebrow">TEMPAT WISATA</div><h1>Kelola destinasi</h1><p>Perbarui informasi tempat yang ditampilkan kepada pengunjung.</p></div>
        <a class="button button-small" href="{{ route('admin.wisata.create') }}">Tambah destinasi <span aria-hidden="true">+</span></a>
    </div>
    <section class="admin-panel">
        <form class="admin-toolbar" action="{{ route('admin.wisata.index') }}" method="GET"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama destinasi..."><button class="button button-small" type="submit">Cari destinasi</button></form>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>DESTINASI</th><th>KATEGORI</th><th>KECAMATAN</th><th>HARGA TIKET</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($tourisms as $tourism)
                <tr><td><div class="table-place"><img src="{{ $tourism->image_url ?: 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=160&q=70' }}" alt=""><span><strong>{{ $tourism->name }}</strong><small>{{ $tourism->address }}</small></span></div></td><td>{{ $tourism->category->name }}</td><td>{{ $tourism->district }}</td><td>{{ $tourism->ticket_price > 0 ? 'Rp'.number_format((float) $tourism->ticket_price, 0, ',', '.') : 'Gratis' }}</td><td><span class="status-tag {{ $tourism->is_published ? 'status-approved' : 'status-pending' }}">{{ $tourism->is_published ? 'TAYANG' : 'DRAF' }}</span></td><td><div class="table-actions"><a class="icon-action" href="{{ route('admin.wisata.edit', $tourism) }}" aria-label="Edit {{ $tourism->name }}">✎</a><form action="{{ route('admin.wisata.destroy', $tourism) }}" method="POST" data-confirm="Hapus {{ $tourism->name }}?">@csrf @method('DELETE')<button class="icon-action danger-action" type="submit" aria-label="Hapus {{ $tourism->name }}">×</button></form></div></td></tr>
            @empty
                <tr><td colspan="6"><div class="admin-empty">Belum ada destinasi. Tambahkan tempat wisata pertama Anda.</div></td></tr>
            @endforelse
        </tbody></table></div>
        <div class="admin-pagination">{{ $tourisms->links() }}</div>
    </section>
@endsection
