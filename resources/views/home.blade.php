@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="home-welcome container" id="about">
        <div class="home-welcome-copy">
            <p class="home-kicker">SELAMAT DATANG DI SIWAS</p>
            <h1>SISTEM INFORMASI TEMPAT WISATA ALAM DI SEMARANG</h1>
            <p>Cari tempat yang ingin dikunjungi, kenali fasilitasnya, lalu rencanakan perjalanan dengan lebih tenang.</p>
            <div class="cover-actions home-actions">
                <a class="button" href="{{ route('tourism.index') }}"><span aria-hidden="true">⌕</span> Cari destinasi</a>
                <a class="button button-outline" href="#why-siputas">ⓘ &nbsp; Tentang SIWAS</a>
            </div>
        </div>
        <a class="home-feature-image" href="{{ route('tourism.index') }}" aria-label="Lihat rekomendasi wisata alam">
            @if ($popularTourisms->isNotEmpty())
                <img src="{{ $popularTourisms->first()->image_url }}" alt="{{ $popularTourisms->first()->name }}">
                <span>{{ $popularTourisms->first()->name }}</span>
            @else
                <div class="placeholder-landscape" aria-hidden="true"><span>△</span><i>◯</i></div>
                <span>Rekomendasi wisata</span>
            @endif
        </a>
    </section>
    <section class="why-section container" id="why-siputas">
        <div class="center-heading">
            <h2>Rencanakan Perjalanan dengan Lebih Mudah</h2>
            <p>Informasi yang Anda perlukan untuk menemukan tempat baru di Semarang.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card"><span>⌖</span><h3>Info yang Jelas</h3><p>Lihat lokasi, jam buka, dan harga tiket.</p></article>
            <article class="feature-card"><span>ϟ</span><h3>Mudah Dicari</h3><p>Temukan destinasi sesuai rencana Anda.</p></article>
            <article class="feature-card"><span>◇</span><h3>Ulasan Pengunjung</h3><p>Baca pengalaman mereka sebelum berangkat.</p></article>
            <article class="feature-card"><span>☺</span><h3>Lebih Siap Berwisata</h3><p>Rencanakan kunjungan tanpa banyak menebak.</p></article>
        </div>
    </section>
    <section class="home-popular container">
        <div class="home-section-heading"><div><p class="home-kicker">PILIHAN PENGUNJUNG</p><h2>Destinasi Populer</h2></div><a class="button button-outline" href="{{ route('tourism.index') }}">Lihat semua destinasi <span aria-hidden="true">→</span></a></div>
        <div class="place-grid">
            @forelse ($popularTourisms as $tourism)
                <x-tourism-card :tourism="$tourism" />
            @empty
                <div class="empty-state"><h3>Belum ada rekomendasi</h3><p>Silakan lihat daftar destinasi untuk menemukan tempat yang menarik.</p></div>
            @endforelse
        </div>
    </section>
@endsection
