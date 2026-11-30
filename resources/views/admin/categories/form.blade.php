@extends('layouts.admin')

@section('title', $category->exists ? 'Ubah kategori' : 'Tambah kategori')
@section('breadcrumb', 'Kategori / '.($category->exists ? 'Ubah' : 'Tambah'))

@section('content')
    <div class="admin-page-heading"><div><div class="eyebrow">KATEGORI DESTINASI</div><h1>{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h1><p>Gunakan kategori untuk membantu pengunjung menemukan destinasi yang mereka cari.</p></div><a class="button button-outline button-small" href="{{ route('admin.kategori.index') }}"><span aria-hidden="true">←</span> Kembali</a></div>
    <form class="admin-panel admin-form narrow-form" action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}" method="POST">
        @csrf
        @if ($category->exists)@method('PUT')@endif
        <div class="form-field"><label for="name">Nama kategori *</label><input id="name" name="name" value="{{ old('name', $category->name) }}" required>@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="form-field"><label for="description">Deskripsi singkat</label><textarea id="description" name="description" rows="5" placeholder="Jelaskan jenis destinasi dalam kategori ini">{{ old('description', $category->description) }}</textarea>@error('description')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="form-actions"><a class="text-link" href="{{ route('admin.kategori.index') }}">Batal</a><button class="button" type="submit">Simpan kategori <span aria-hidden="true">↗</span></button></div>
    </form>
@endsection
