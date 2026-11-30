@extends('layouts.admin-auth')

@section('title', 'Informasi akun admin')

@section('content')
    <section class="auth-page container">
        <div class="auth-card admin-login-card">
            <img class="admin-login-logo" src="{{ asset('images/siwas-logo.png') }}" alt="Logo SIWAS">
            <h1>Akun Admin SIWAS</h1>
            <p class="auth-subtitle">Akun admin tidak dapat didaftarkan secara mandiri melalui halaman ini.</p>
            <div class="form-alert" role="note">
                Akun pengelola hanya diterbitkan oleh administrator utama. Jika Anda mendapat tugas sebagai pengelola, hubungi administrator utama untuk meminta akun dan menghubungkan email Google Anda.
            </div>
            <a class="button button-full" href="{{ route('admin.login') }}">Lanjut ke login admin</a>
            <p class="auth-switch admin-login-back"><a href="{{ route('landing') }}">← Kembali ke beranda</a></p>
        </div>
    </section>
@endsection
