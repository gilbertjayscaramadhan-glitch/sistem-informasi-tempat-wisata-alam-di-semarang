@extends('layouts.app')

@section('title', 'SIWAS — Wisata Alam Semarang')

@section('content')
    <section class="cover-page">
        <div class="cover-panel">
            <h1>SISTEM INFORMASI<br class="desktop-break"> WISATA ALAM DI SEMARANG</h1>
            <p>Siapkan perjalanan Anda dengan informasi destinasi wisata alam Semarang yang mudah ditemukan.</p>
            <div class="cover-actions">
                <a class="button" href="{{ route('login') }}">Masuk ke akun</a>
                <a class="button button-outline" href="{{ route('register') }}">Buat akun</a>
            </div>
        </div>
    </section>
@endsection
