@extends('layouts.admin')

@section('title', 'Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
    <div class="admin-page-heading">
        <div><div class="eyebrow">KATEGORI DESTINASI</div><h1>Kelola kategori</h1><p>Kelompokkan destinasi agar lebih mudah ditemukan pengunjung.</p></div>
        <a class="button button-small" href="{{ route('admin.kategori.create') }}">Tambah kategori <span aria-hidden="true">+</span></a>
    </div>
    <section class="admin-panel">
        <div class="table-wrap"><table class="data-table"><thead><tr><th>KATEGORI</th><th>DESKRIPSI</th><th>JUMLAH DESTINASI</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($categories as $category)
                <tr><td><strong>{{ $category->name }}</strong></td><td>{{ \Illuminate\Support\Str::limit($category->description, 90) ?: 'Belum ada deskripsi' }}</td><td>{{ $category->tourisms_count }} destinasi</td><td><div class="table-actions"><a class="icon-action" href="{{ route('admin.kategori.edit', $category) }}" aria-label="Ubah kategori {{ $category->name }}">✎</a><form action="{{ route('admin.kategori.destroy', $category) }}" method="POST" data-confirm="Hapus kategori {{ $category->name }}?">@csrf @method('DELETE')<button class="icon-action danger-action" type="submit" aria-label="Hapus kategori {{ $category->name }}">×</button></form></div></td></tr>
            @empty<tr><td colspan="4"><div class="admin-empty">Belum ada kategori. Tambahkan kategori agar destinasi lebih mudah dikelompokkan.</div></td></tr>@endforelse
        </tbody></table></div>
        <div class="admin-pagination">{{ $categories->links() }}</div>
    </section>
@endsection
