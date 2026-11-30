@extends('layouts.app')

@section('title', 'Profil Anda')

@section('content')
    <section class="container profile-page">
        <nav class="breadcrumbs" aria-label="Navigasi halaman"><a href="{{ route('home') }}">⌂ &nbsp;Beranda</a><span>›</span><span>Profil Anda</span></nav>
        <div class="profile-page-grid">
            <aside class="profile-sidebar">
                <div class="profile-person">
                    <div class="profile-avatar">{{ mb_substr($user->name, 0, 1) }}</div>
                    <h1>{{ $user->name }}</h1>
                    <p>{{ $user->email }}</p>
                </div>
                <nav aria-label="Menu profil">
                    <a class="active" href="#profile-information">♙ &nbsp; Profil Saya</a>
                    <a href="#profile-activity">☆ &nbsp; Ulasan saya</a>
                </nav>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="button button-outline button-full" type="submit">♧ &nbsp; Keluar</button></form>
            </aside>
            <div class="profile-content">
                <section class="profile-information-card" id="profile-information">
                    <div class="profile-card-heading"><span aria-hidden="true">♙</span><h2>Informasi akun</h2></div>
                    <div class="profile-info-layout">
                        <div class="profile-portrait">
                            <div class="profile-avatar profile-avatar-large">{{ mb_substr($user->name, 0, 1) }}</div>
                            <span class="profile-joined">Bergabung sejak {{ $user->created_at->format('d M Y') }}</span>
                        </div>
                        <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                            @csrf
                            @method('PUT')
                            <label for="name">Nama lengkap</label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')<small class="field-error">{{ $message }}</small>@enderror
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')<small class="field-error">{{ $message }}</small>@enderror
                            <label for="password">Kata sandi baru <span>(opsional)</span></label>
                            <div class="password-field">
                                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Biarkan kosong jika tidak ingin menggantinya">
                                <button class="password-toggle" type="button" data-password-toggle aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" aria-pressed="false">
                                    <svg class="password-icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <svg class="password-icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.3 0 2.4-.3 3.4-.8"></path></svg>
                                </button>
                            </div>
                            @error('password')<small class="field-error">{{ $message }}</small>@enderror
                            <label for="password_confirmation">Ulangi kata sandi</label>
                            <div class="password-field">
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                                <button class="password-toggle" type="button" data-password-toggle aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" aria-pressed="false">
                                    <svg class="password-icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <svg class="password-icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.3 0 2.4-.3 3.4-.8"></path></svg>
                                </button>
                            </div>
                            <button class="button button-small profile-save" type="submit">✎ &nbsp; Simpan perubahan</button>
                        </form>
                    </div>
                </section>
                <section class="profile-activity-card" id="profile-activity">
                    <div class="profile-card-heading"><span aria-hidden="true">▥</span><h2>Aktivitas Anda</h2></div>
                    <div class="activity-stats">
                        <div><strong>♧</strong><b>{{ $user->reviews()->count() }}</b><span>Ulasan yang ditulis</span></div>
                        <div><strong>◷</strong><b>{{ $user->created_at->diffInDays(now()) }}</b><span>Hari bersama SIWAS</span></div>
                    </div>
                    @if ($user->reviews()->with('tourism')->latest()->exists())
                        <div class="profile-review-list">
                            @foreach ($user->reviews()->with('tourism')->latest()->take(5)->get() as $review)
                                <article><a href="{{ route('tourism.show', $review->tourism) }}">{{ $review->tourism->name }}</a><span class="rating">{{ str_repeat('★', $review->rating) }}</span><p>{{ $review->comment }}</p><small>{{ $review->is_approved ? 'Sudah ditampilkan' : 'Sedang ditinjau' }} · {{ $review->created_at->format('d M Y') }}</small></article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </section>
@endsection
