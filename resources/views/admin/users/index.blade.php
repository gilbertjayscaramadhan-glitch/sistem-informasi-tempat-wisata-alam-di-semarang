@extends('layouts.admin')

@section('title', 'Pengunjung')
@section('breadcrumb', 'Pengunjung')

@section('content')
    <div class="admin-page-heading"><div><div class="eyebrow">KOMUNITAS SIWAS</div><h1>Pengunjung SIWAS</h1><p>Orang-orang yang sudah bergabung dan berbagi pengalaman wisata.</p></div></div>
    <section class="admin-panel">
        <div class="table-wrap"><table class="data-table"><thead><tr><th>NAMA</th><th>ALAMAT EMAIL</th><th>ULASAN</th><th>BERGABUNG</th></tr></thead><tbody>
            @forelse ($users as $user)
                <tr><td><div class="table-place"><span class="activity-avatar">{{ mb_substr($user->name, 0, 1) }}</span><strong>{{ $user->name }}</strong></div></td><td>{{ $user->email }}</td><td>{{ $user->reviews_count }} ulasan</td><td>{{ $user->created_at->format('d M Y') }}</td></tr>
            @empty<tr><td colspan="4"><div class="admin-empty">Belum ada pengunjung yang mendaftar.</div></td></tr>@endforelse
        </tbody></table></div>
        <div class="admin-pagination">{{ $users->links() }}</div>
    </section>
@endsection
