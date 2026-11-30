@extends('layouts.app')

@section('title', 'Buat akun')

@section('content')
    <section class="auth-page container">
        <div class="auth-card">
            <h1>Buat Akun SIWAS</h1>
            <p class="auth-subtitle">Daftar untuk menyimpan rencana dan berbagi cerita tentang tempat yang Anda kunjungi.</p>
            <form action="{{ route('register.store') }}" method="POST" class="form-stack">
                @csrf
                <label class="field-label" for="name">♙ &nbsp;Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama Anda" autocomplete="name" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
                <label class="field-label" for="email">✉ &nbsp;Alamat email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
                <label class="field-label" for="password">♙ &nbsp;Kata sandi</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" placeholder="Buat kata sandi (minimal 8 karakter)" autocomplete="new-password" required>
                    <button class="password-toggle" type="button" data-password-toggle aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="password-icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="password-icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.3 0 2.4-.3 3.4-.8"></path></svg>
                    </button>
                </div>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
                <label class="field-label" for="password_confirmation">♙ &nbsp;Ulangi kata sandi</label>
                <div class="password-field">
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Masukkan kata sandi sekali lagi" autocomplete="new-password" required>
                    <button class="password-toggle" type="button" data-password-toggle aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="password-icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg class="password-icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.3 0 2.4-.3 3.4-.8"></path></svg>
                    </button>
                </div>
                <button class="button button-full" type="submit">Buat akun</button>
            </form>
            <div class="auth-divider"><span>atau</span></div>
            <a class="button button-outline button-full google-button" href="{{ route('auth.google.redirect', ['mode' => 'visitor']) }}"><span aria-hidden="true">G</span> Lanjutkan dengan Google</a>
            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk ke akun</a></p>
        </div>
    </section>
@endsection
