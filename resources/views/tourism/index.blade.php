@extends('layouts.app')

@section('title', 'Jelajahi wisata alam')

@section('content')
    <section class="destination-page container">
        <header class="destination-hero">
            <div class="destination-hero-copy">
                <span class="destination-eyebrow">DIREKTORI WISATA SEMARANG</span>
                <h1>Temukan tempat untuk <em>petualangan</em> berikutnya.</h1>
                <p>Jelajahi destinasi alam, bandingkan informasi, lalu pilih tempat yang paling sesuai dengan rencana Anda.</p>
            </div>
            <form class="destination-search" action="{{ route('tourism.index') }}" method="GET" role="search">
                <input type="hidden" name="sort" value="{{ request('sort', 'popular') }}">
                @foreach ($selectedDistricts as $district)<input type="hidden" name="district[]" value="{{ $district }}">@endforeach
                @foreach ($selectedCategories as $category)<input type="hidden" name="category[]" value="{{ $category }}">@endforeach
                @foreach ($selectedPrices as $price)<input type="hidden" name="price[]" value="{{ $price }}">@endforeach
                <label class="destination-search-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 4 4"></path></svg>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama destinasi atau lokasi..." aria-label="Cari nama destinasi atau lokasi">
                </label>
                <button class="button destination-search-button" type="submit">Cari destinasi</button>
            </form>
        </header>
        <div class="destination-layout">
            <aside class="filter-sidebar">
                <div class="filter-heading">
                    <div class="filter-title"><span aria-hidden="true">☷</span><div><strong>Temukan yang cocok</strong><small>Atur pilihan destinasi Anda</small></div></div>
                    @if (request()->hasAny(['q', 'district', 'category', 'price']))
                        <a class="filter-reset" href="{{ route('tourism.index', request()->only('q', 'sort')) }}">Reset</a>
                    @endif
                </div>
                <form action="{{ route('tourism.index') }}" method="GET">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="sort" value="{{ request('sort', 'popular') }}">
                    <fieldset class="filter-group">
                        <legend>Kategori</legend>
                        @foreach ($categories as $category)
                            <label><input type="checkbox" name="category[]" value="{{ $category->id }}" @checked($selectedCategories->contains($category->id))><span>{{ $category->name }}</span><small>{{ $category->published_tourisms_count }}</small></label>
                        @endforeach
                    </fieldset>
                    <fieldset class="filter-group">
                        <legend>Lokasi</legend>
                        @foreach ($districts as $district)
                            <label><input type="checkbox" name="district[]" value="{{ $district }}" @checked($selectedDistricts->contains($district))><span>{{ $district }}</span></label>
                        @endforeach
                    </fieldset>
                    <fieldset class="filter-group">
                        <legend>Harga tiket</legend>
                        <label><input type="checkbox" name="price[]" value="free" @checked($selectedPrices->contains('free'))><span>Gratis</span></label>
                        <label><input type="checkbox" name="price[]" value="under_10" @checked($selectedPrices->contains('under_10'))><span>Di bawah Rp10.000</span></label>
                        <label><input type="checkbox" name="price[]" value="10_25" @checked($selectedPrices->contains('10_25'))><span>Rp10.000–Rp25.000</span></label>
                        <label><input type="checkbox" name="price[]" value="over_25" @checked($selectedPrices->contains('over_25'))><span>Di atas Rp25.000</span></label>
                    </fieldset>
                    <button class="button button-full filter-submit" type="submit">Terapkan filter <span aria-hidden="true">→</span></button>
                </form>
            </aside>
            <div class="destination-results">
                <div class="results-toolbar">
                    <div class="results-summary">
                        <span class="results-kicker">PILIHAN DESTINASI</span>
                        <p><strong>{{ $tourisms->total() }}</strong> tempat ditemukan</p>
                    </div>
                    <label class="sort-select"><span>Urutkan</span><select name="sort" form="destination-sort" data-sort-submit><option value="popular" @selected(request('sort', 'popular') === 'popular')>Paling populer</option><option value="rating" @selected(request('sort') === 'rating')>Rating tertinggi</option><option value="price_low" @selected(request('sort') === 'price_low')>Tiket termurah</option><option value="price_high" @selected(request('sort') === 'price_high')>Tiket termahal</option></select></label>
                    <form id="destination-sort" action="{{ route('tourism.index') }}" method="GET">
                        <input type="hidden" name="q" value="{{ request('q') }}">
                        @foreach ($selectedDistricts as $district)<input type="hidden" name="district[]" value="{{ $district }}">@endforeach
                        @foreach ($selectedCategories as $category)<input type="hidden" name="category[]" value="{{ $category }}">@endforeach
                        @foreach ($selectedPrices as $price)<input type="hidden" name="price[]" value="{{ $price }}">@endforeach
                    </form>
                </div>
                @if ($selectedFilterLabels->isNotEmpty())
                    <div class="active-filters" aria-label="Filter yang sedang digunakan">
                        <span>Filter aktif</span>
                        @foreach ($selectedFilterLabels as $filterLabel)<span class="active-filter-chip">{{ $filterLabel }}</span>@endforeach
                        <a href="{{ route('tourism.index', request()->only('q', 'sort')) }}">Hapus filter</a>
                    </div>
                @endif
                @if ($tourisms->total() > 0)
                    <p class="results-range">Menampilkan {{ $tourisms->firstItem() }}–{{ $tourisms->lastItem() }} dari {{ $tourisms->total() }} destinasi</p>
                @endif
                <div class="place-grid">
                    @forelse ($tourisms as $tourism)
                        <x-tourism-card :tourism="$tourism" />
                    @empty
                        <div class="empty-state empty-wide"><span>⌕</span><h3>Belum menemukan tempat yang cocok</h3><p>Coba ubah kata kunci atau filter untuk melihat destinasi lainnya.</p><a class="text-link" href="{{ route('tourism.index') }}">Lihat semua destinasi →</a></div>
                    @endforelse
                </div>
                @if ($tourisms->hasPages())
                    <nav class="pager" aria-label="Navigasi halaman wisata">
                        @if ($tourisms->onFirstPage())
                            <span class="pager-arrow is-disabled" aria-label="Halaman sebelumnya"><span aria-hidden="true">←</span> Sebelumnya</span>
                        @else
                            <a class="pager-arrow" href="{{ $tourisms->previousPageUrl() }}" rel="prev"><span aria-hidden="true">←</span> Sebelumnya</a>
                        @endif
                        <span class="pager-page">Halaman <strong>{{ $tourisms->currentPage() }}</strong> dari {{ $tourisms->lastPage() }}</span>
                        @if ($tourisms->hasMorePages())
                            <a class="pager-arrow" href="{{ $tourisms->nextPageUrl() }}" rel="next">Selanjutnya <span aria-hidden="true">→</span></a>
                        @else
                            <span class="pager-arrow is-disabled" aria-label="Halaman berikutnya">Selanjutnya <span aria-hidden="true">→</span></span>
                        @endif
                    </nav>
                @endif
            </div>
        </div>
    </section>
@endsection
