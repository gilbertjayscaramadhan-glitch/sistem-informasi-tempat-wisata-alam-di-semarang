@extends('layouts.app')

@section('title', $tourism->name)

@section('content')
    <div class="container detail-page">
        <nav class="breadcrumbs" aria-label="Navigasi halaman"><a href="{{ route('home') }}">⌂ &nbsp;Beranda</a><span>›</span><a href="{{ route('tourism.index') }}">Jelajahi</a><span>›</span><span>{{ $tourism->name }}</span></nav>
        <section class="detail-overview">
            <div class="detail-gallery">
                <a class="detail-main-image" href="{{ $tourism->image_url ?: route('tourism.show', $tourism) }}" target="{{ $tourism->image_url ? '_blank' : '_self' }}" rel="noopener noreferrer">
                    @if ($tourism->image_url)
                        <img src="{{ $tourism->image_url }}" alt="{{ $tourism->name }}">
                    @else
                        <div class="placeholder-landscape" aria-hidden="true"><span>△</span><i>◯</i></div><span>Foto destinasi</span>
                    @endif
                </a>
                @if (count($tourism->gallery ?? []) > 0)
                    <div class="detail-thumbnails">
                        @foreach (array_slice($tourism->gallery, 0, 4) as $image)
                            <a href="{{ $image }}" target="_blank" rel="noopener noreferrer" aria-label="Buka foto {{ $tourism->name }}" title="Buka foto"><img src="{{ $image }}" alt="Foto {{ $tourism->name }}" loading="lazy"></a>
                        @endforeach
                    </div>
                @endif
            </div>
            <article class="detail-summary">
                <div class="detail-location"><span aria-hidden="true">●</span> {{ $tourism->district }}</div>
                <h1>{{ $tourism->name }}</h1>
                <p class="detail-address"><span aria-hidden="true">⌖</span> {{ $tourism->address }}</p>
                <div class="detail-rating"><span aria-hidden="true">★</span> <strong>{{ number_format((float) ($tourism->approved_reviews_avg_rating ?? 0), 1) }}</strong><span>({{ $reviews->total() }} ulasan)</span><i></i><span class="detail-price">{{ $tourism->ticket_price > 0 ? 'Rp '.number_format((float) $tourism->ticket_price, 0, ',', '.') : 'Gratis' }}</span></div>
                <p class="detail-description">{{ $tourism->description }}</p>
                <div class="detail-info">
                    <h2>Informasi destinasi</h2>
                    <dl>
                        <div><dt>⌖ &nbsp;Alamat</dt><dd>{{ $tourism->address }}</dd></div>
                        <div><dt>◷ &nbsp;Jam buka</dt><dd>{{ $tourism->opening_hours ?: 'Belum ada informasi' }}</dd></div>
                        <div><dt>◇ &nbsp;Kategori</dt><dd>{{ $tourism->category->name }}</dd></div>
                        <div><dt>★ &nbsp;Rating</dt><dd>{{ number_format((float) ($tourism->approved_reviews_avg_rating ?? 0), 1) }} / 5.0</dd></div>
                    </dl>
                </div>
                <a class="button detail-visit-button" href="{{ $tourism->map_url ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($tourism->address.', Semarang') }}" rel="noopener noreferrer">♧ &nbsp; Lihat petunjuk arah</a>
            </article>
        </section>
        <section class="detail-bottom">
            <article class="map-card">
                <h2>Temukan lokasinya</h2>
                <iframe title="Peta {{ $tourism->name }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q={{ urlencode($tourism->address.', Semarang') }}&output=embed"></iframe>
                <a class="button button-outline" href="{{ $tourism->map_url ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($tourism->address.', Semarang') }}" rel="noopener noreferrer">⌖ &nbsp; Buka di Google Maps</a>
                <a class="map-return-link" href="{{ route('home') }}"><span aria-hidden="true">←</span> Kembali ke SIWAS</a>
            </article>
            <article class="detail-reviews" id="ulasan">
                <div class="detail-reviews-heading"><h2>Cerita pengunjung</h2><span>{{ $reviews->total() }} ulasan</span></div>
                @forelse ($reviews as $review)
                    @if ($loop->first)
                        <div class="review-card">
                            <div class="review-avatar">{{ mb_substr($review->user->name, 0, 1) }}</div>
                            <div><div class="review-byline"><strong>{{ $review->user->name }}</strong><small>{{ $review->created_at->translatedFormat('d M Y') }}</small></div><span class="rating">{{ str_repeat('★', $review->rating) }}<span class="muted-stars">{{ str_repeat('★', 5 - $review->rating) }}</span></span><p>{{ $review->comment }}</p></div>
                        </div>
                    @endif
                @empty
                    <p class="no-reviews">Belum ada yang berbagi pengalaman di sini.</p>
                @endforelse
                @if ($reviews->hasPages())<div class="review-pagination">{{ $reviews->links() }}</div>@endif
                @auth
                    @if (!auth()->user()->isAdmin())
                        <a class="text-link" href="{{ route('tourism.reviews.create', $tourism) }}">{{ $myReview ? 'Perbarui ulasan Anda' : 'Ceritakan pengalaman Anda' }} <span aria-hidden="true">→</span></a>
                    @endif
                @else
                    <a class="text-link" href="{{ route('login') }}">Masuk untuk menulis ulasan <span aria-hidden="true">→</span></a>
                @endauth
            </article>
        </section>
        <nav class="detail-navigation" aria-label="Destinasi lainnya">
            <div class="detail-nav-links">
                @if ($previousTourism)<a href="{{ route('tourism.show', $previousTourism->slug) }}"><span aria-hidden="true">←</span><small>Sebelumnya</small></a>@else<span class="detail-nav-disabled"><span aria-hidden="true">←</span><small>Sebelumnya</small></span>@endif
                <a href="{{ route('tourism.index') }}"><small>Lihat semua destinasi</small></a>
                @if ($nextTourism)<a href="{{ route('tourism.show', $nextTourism->slug) }}"><small>Selanjutnya</small><span aria-hidden="true">→</span></a>@else<span class="detail-nav-disabled"><small>Selanjutnya</small><span aria-hidden="true">→</span></span>@endif
            </div>
        </nav>
    </div>
@endsection
