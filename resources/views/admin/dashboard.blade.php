@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('breadcrumb', 'Ringkasan')

@section('content')
    <div class="admin-page-heading">
        <div><div class="eyebrow">{{ now()->translatedFormat('l, d F Y') }}</div><h1>Selamat datang, {{ auth()->user()->name }}!</h1><p>Semua yang Anda perlukan untuk mengelola destinasi dan ulasan pengunjung.</p></div>
        <a class="button button-small" href="{{ route('admin.wisata.create') }}">Tambah destinasi <span aria-hidden="true">+</span></a>
    </div>
    <div class="stats-grid">
        <article class="stat-card"><span class="stat-icon">⌖</span><span class="stat-label">TEMPAT WISATA</span><strong>{{ number_format($tourismCount) }}</strong><small>Destinasi di SIWAS</small></article>
        <article class="stat-card"><span class="stat-icon">◈</span><span class="stat-label">KATEGORI</span><strong>{{ number_format($categoryCount) }}</strong><small>Kelompok destinasi</small></article>
        <article class="stat-card"><span class="stat-icon">☆</span><span class="stat-label">ULASAN</span><strong>{{ number_format($reviewCount) }}</strong><small>{{ $pendingReviewCount }} ulasan menunggu ditinjau</small></article>
        <article class="stat-card"><span class="stat-icon">♙</span><span class="stat-label">PENGUNJUNG</span><strong>{{ number_format($visitorCount) }}</strong><small>Pengguna terdaftar</small></article>
    </div>
    <div class="admin-dashboard-grid">
        <section class="admin-panel">
        <div class="admin-panel-heading"><div><div class="eyebrow">KABAR TERBARU</div><h2>Ulasan dari pengunjung</h2></div><a class="text-link" href="{{ route('admin.reviews.index') }}">Lihat semua →</a></div>
        @forelse ($recentReviews as $review)
            <div class="activity-row"><span class="activity-avatar">{{ mb_substr($review->user->name, 0, 1) }}</span><div class="activity-copy"><strong>{{ $review->user->name }}</strong><span>bercerita tentang <b>{{ $review->tourism->name }}</b></span><small>{{ $review->created_at->diffForHumans() }}</small></div><span class="rating">★ {{ $review->rating }}</span><span class="status-tag {{ $review->is_approved ? 'status-approved' : 'status-pending' }}">{{ $review->is_approved ? 'DITAYANGKAN' : 'PERLU DITINJAU' }}</span></div>
        @empty
            <div class="admin-empty">Belum ada ulasan. Ulasan pengunjung akan muncul di sini.</div>
        @endforelse
        </section>
        <section class="admin-panel admin-quick-panel">
            <div class="admin-panel-heading"><div><div class="eyebrow">JALAN PINTAS</div><h2>Apa yang ingin Anda lakukan?</h2></div></div>
            <div class="admin-quick-actions">
                <a href="{{ route('admin.wisata.create') }}"><span aria-hidden="true">＋</span><strong>Tambah destinasi</strong><small>Masukkan tempat wisata baru</small></a>
                <a href="{{ route('admin.kategori.create') }}"><span aria-hidden="true">◈</span><strong>Buat kategori</strong><small>Atur kelompok destinasi</small></a>
                <a href="{{ route('admin.users.index') }}"><span aria-hidden="true">♙</span><strong>Lihat pengunjung</strong><small>Kenali komunitas SIWAS</small></a>
                <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}"><span aria-hidden="true">☆</span><strong>Tinjau ulasan</strong><small>{{ $pendingReviewCount }} ulasan menunggu</small></a>
            </div>
        </section>
    </div>
@endsection
