@props(['tourism'])
<article class="place-card">
    <a class="place-image" href="{{ route('tourism.show', $tourism) }}">
        @if ($tourism->image_url)
            <img src="{{ $tourism->image_url }}" alt="{{ $tourism->name }}" loading="lazy">
        @else
            <div class="placeholder-landscape" aria-hidden="true"><span>△</span><i>◯</i></div>
        @endif
        <span class="image-label"><span aria-hidden="true">●</span> {{ $tourism->district }}</span>
    </a>
    <div class="place-copy">
        <h3><a href="{{ route('tourism.show', $tourism) }}">{{ $tourism->name }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit($tourism->description, 105) }}</p>
        <div class="place-bottom">
            <span class="rating"><span aria-hidden="true">★</span> {{ number_format((float) ($tourism->approved_reviews_avg_rating ?? 0), 1) }} <small>({{ $tourism->approved_reviews_count ?? 0 }} ulasan)</small></span>
            <span class="price">♧ &nbsp;{{ $tourism->ticket_price > 0 ? 'Rp '.number_format((float) $tourism->ticket_price, 0, ',', '.') : 'Gratis' }}</span>
        </div>
    </div>
</article>
