@extends('layouts.admin')

@section('title', $tourism->exists ? 'Ubah destinasi' : 'Tambah destinasi')
@section('breadcrumb', 'Destinasi / '.($tourism->exists ? 'Ubah' : 'Tambah'))

@section('content')
    <div class="admin-page-heading">
        <div><div class="eyebrow">INFORMASI DESTINASI</div><h1>{{ $tourism->exists ? 'Ubah destinasi' : 'Tambah destinasi' }}</h1><p>Isi informasi selengkap mungkin agar pengunjung bisa merencanakan kunjungan.</p></div>
        <a class="button button-outline button-small" href="{{ route('admin.wisata.index') }}"><span aria-hidden="true">←</span> Kembali</a>
    </div>
    <form class="admin-panel admin-form" action="{{ $tourism->exists ? route('admin.wisata.update', $tourism) : route('admin.wisata.store') }}" method="POST">
        @csrf
        @if ($tourism->exists)@method('PUT')@endif
        <div class="form-grid">
            <div class="form-field"><label for="name">Nama destinasi *</label><input id="name" name="name" value="{{ old('name', $tourism->name) }}" required>@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="category_id">Kategori *</label><select id="category_id" name="category_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $tourism->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="district">Kecamatan *</label><input id="district" name="district" value="{{ old('district', $tourism->district) }}" required>@error('district')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="address">Alamat lengkap *</label><input id="address" name="address" value="{{ old('address', $tourism->address) }}" required>@error('address')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="opening_hours">Jam buka</label><input id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $tourism->opening_hours) }}" placeholder="Contoh: 08.00–17.00 WIB"></div>
            <div class="form-field"><label for="ticket_price">Harga tiket (Rp) *</label><input id="ticket_price" name="ticket_price" type="number" min="0" step="1000" value="{{ old('ticket_price', $tourism->ticket_price ?? 0) }}" required>@error('ticket_price')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field form-full">
                <label for="image_url">Tautan foto utama</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $tourism->image_url) }}" placeholder="Tempel tautan foto di sini" data-url-preview-input="image_url_preview">
                @error('image_url')<small class="field-error">{{ $message }}</small>@enderror
                <div class="link-preview image-link-preview" id="image_url_preview" data-url-preview="image">
                    <img alt="Pratinjau foto destinasi" data-preview-image hidden>
                    <span data-preview-status>Tempel tautan foto untuk melihat pratinjau.</span>
                    <a href="#" target="_blank" rel="noopener noreferrer" data-preview-link hidden>Buka foto utama <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="form-field form-full">
                <label for="gallery_text">Tautan foto lainnya <span>— masukkan satu tautan per baris</span></label>
                <textarea id="gallery_text" name="gallery_text" rows="4" placeholder="Tempel tautan foto, satu per baris" data-gallery-preview-input="gallery_preview">{{ old('gallery_text', implode("\n", $tourism->gallery ?? [])) }}</textarea>
                @error('gallery_text')<small class="field-error">{{ $message }}</small>@enderror
                <div class="link-preview gallery-link-preview" id="gallery_preview" data-gallery-preview>
                    <span data-preview-status>Tempel satu atau beberapa tautan foto, satu per baris.</span>
                    <ul data-preview-links></ul>
                </div>
            </div>
            <div class="form-field form-full">
                <label for="map_url">Tautan Google Maps <span>(opsional)</span></label>
                <input id="map_url" name="map_url" type="url" value="{{ old('map_url', $tourism->map_url) }}" placeholder="https://maps.google.com/..." autocomplete="url" data-url-preview-input="map_url_preview">
                @error('map_url')<small class="field-error">{{ $message }}</small>@enderror
                <div class="link-preview" id="map_url_preview" data-url-preview="link">
                    <span data-preview-status>Tempel tautan Google Maps untuk membuka lokasinya.</span>
                    <a href="#" rel="noopener noreferrer" data-preview-link hidden>Buka lokasi di Google Maps <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="form-field form-full"><label for="description">Cerita tentang destinasi ini *</label><textarea id="description" name="description" rows="6" required>{{ old('description', $tourism->description) }}</textarea>@error('description')<small class="field-error">{{ $message }}</small>@enderror</div>
        </div>
        <div class="toggle-row"><label><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $tourism->is_popular))><span>Tandai sebagai destinasi populer</span></label><label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $tourism->exists ? $tourism->is_published : true))><span>Tampilkan di halaman pengunjung</span></label></div>
        <div class="form-actions"><a class="text-link" href="{{ route('admin.wisata.index') }}">Batal</a><button class="button" type="submit">Simpan destinasi <span aria-hidden="true">↗</span></button></div>
    </form>
@endsection
