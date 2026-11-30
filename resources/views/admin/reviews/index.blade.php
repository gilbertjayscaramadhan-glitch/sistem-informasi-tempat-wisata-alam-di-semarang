@extends('layouts.admin')

@section('title', 'Ulasan pengunjung')
@section('breadcrumb', 'Ulasan pengunjung')

@section('content')
    <div class="admin-page-heading"><div><div class="eyebrow">CERITA PENGUNJUNG</div><h1>Ulasan pengunjung</h1><p>Baca ulasan dan tentukan mana yang siap ditampilkan.</p></div></div>
    <section class="admin-panel">
        <div class="review-filters"><a @class(['active' => !in_array($status, ['pending', 'approved'], true)]) href="{{ route('admin.reviews.index') }}">Semua ulasan</a><a @class(['active' => $status === 'pending']) href="{{ route('admin.reviews.index', ['status' => 'pending']) }}">Perlu ditinjau</a><a @class(['active' => $status === 'approved']) href="{{ route('admin.reviews.index', ['status' => 'approved']) }}">Sudah ditampilkan</a></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>PENGUNJUNG</th><th>WISATA</th><th>ULASAN</th><th>RATING</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($reviews as $review)
                <tr><td><strong>{{ $review->user->name }}</strong><small class="table-secondary">{{ $review->created_at->format('d M Y') }}</small></td><td>{{ $review->tourism->name }}</td><td class="review-cell">{{ \Illuminate\Support\Str::limit($review->comment, 90) }}</td><td><span class="rating">★ {{ $review->rating }}</span></td><td><span class="status-tag {{ $review->is_approved ? 'status-approved' : 'status-pending' }}">{{ $review->is_approved ? 'DISETUJUI' : 'MENUNGGU' }}</span></td><td><div class="table-actions">
                    @if (!$review->is_approved)<form action="{{ route('admin.reviews.approve', $review) }}" method="POST">@csrf @method('PATCH')<button class="button button-tiny" type="submit">Tampilkan</button></form>@endif
                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" data-confirm="Hapus ulasan ini? Tindakan ini tidak dapat dibatalkan.">@csrf @method('DELETE')<button class="icon-action danger-action" type="submit" aria-label="Hapus ulasan">×</button></form>
                </div></td></tr>
            @empty<tr><td colspan="6"><div class="admin-empty">Belum ada ulasan di sini.</div></td></tr>@endforelse
        </tbody></table></div>
        <div class="admin-pagination">{{ $reviews->links() }}</div>
    </section>
@endsection
