@extends('layouts.app')

@section('title', 'Ulasan '.$tourism->name)

@section('content')
    <section class="review-page container">
        <nav class="breadcrumbs" aria-label="Navigasi halaman"><a href="{{ route('tourism.show', $tourism) }}">⌂ &nbsp;{{ $tourism->name }}</a><span>›</span><span>Ulasan Anda</span></nav>
        <article class="review-form-card">
            <div class="review-place-summary">
                <div class="review-place-image">
                    @if ($tourism->image_url)
                        <img src="{{ $tourism->image_url }}" alt="{{ $tourism->name }}">
                    @else
                        <div class="placeholder-landscape" aria-hidden="true"><span>△</span><i>◯</i></div><span>Foto destinasi</span>
                    @endif
                </div>
                <div>
                    <h1>{{ $tourism->name }}</h1>
                    <p><span aria-hidden="true">⌖</span> {{ $tourism->address }}</p>
                    <div class="detail-rating"><span aria-hidden="true">★</span><strong>{{ number_format((float) $tourism->approvedReviews()->avg('rating'), 1) }}</strong><span>{{ $tourism->approvedReviews()->count() }} ulasan</span></div>
                </div>
            </div>
            <form action="{{ route('tourism.reviews.store', $tourism) }}" method="POST" class="review-form-page">
                @csrf
                <h2>{{ $myReview ? 'Perbarui ulasan Anda' : 'Bagaimana pengalaman Anda?' }}</h2>
                <p>Ceritakan kunjungan Anda agar orang lain bisa merencanakan perjalanan mereka.</p>
                <div class="rating-picker" role="radiogroup" aria-label="Pilih nilai ulasan">
                    @for ($rating = 1; $rating <= 5; $rating++)
                        <button class="rating-star {{ old('rating', $myReview?->rating ?? 0) >= $rating ? 'selected' : '' }}" type="button" data-rating="{{ $rating }}" aria-label="Beri {{ $rating }} bintang" aria-pressed="{{ old('rating', $myReview?->rating ?? 0) >= $rating ? 'true' : 'false' }}">☆</button>
                    @endfor
                    <input type="hidden" name="rating" value="{{ old('rating', $myReview?->rating ?? '') }}" data-rating-value>
                    <span>Pilih bintang</span>
                </div>
                @error('rating')<p class="field-error">{{ $message }}</p>@enderror
                <label class="sr-only" for="comment">Ceritakan pengalaman Anda</label>
                <textarea id="comment" name="comment" rows="4" maxlength="2000" required placeholder="Apa yang paling Anda sukai dari kunjungan ini?">{{ old('comment', $myReview?->comment) }}</textarea>
                @error('comment')<p class="field-error">{{ $message }}</p>@enderror
                <div class="review-form-actions">
                    <a class="button button-outline" href="{{ route('tourism.show', $tourism) }}"><span aria-hidden="true">←</span> Kembali</a>
                    <button class="button" type="submit"><span aria-hidden="true">➤</span> Kirim ulasan</button>
                </div>
            </form>
        </article>
    </section>
@endsection
