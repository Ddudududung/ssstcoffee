@extends('admin.layout')

@php
    $isEdit = $item->exists;
    $action = $isEdit ? route('admin.outlets.update', $item) : route('admin.outlets.store');
@endphp

@section('title', $isEdit ? 'Ubah outlet' : 'Tambah outlet')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Outlet</p>
            <h1>{{ $isEdit ? 'Ubah outlet.' : 'Tambah outlet.' }}</h1>
            <p class="page-head__sub">Link delivery boleh dikosongkan.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--ghost btn--sm" href="{{ route('admin.outlets.index') }}">Kembali</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel__body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nama outlet</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" maxlength="120" required>
                    </div>
                    <div class="field">
                        <label for="city">Kota</label>
                        <input id="city" name="city" type="text" value="{{ old('city', $item->city) }}" maxlength="80" required>
                    </div>
                    <div class="field field--full">
                        <label for="address">Alamat lengkap</label>
                        <textarea id="address" name="address" maxlength="500" required>{{ old('address', $item->address) }}</textarea>
                    </div>
                    <div class="field">
                        <label for="opening_hours">Jam buka</label>
                        <input id="opening_hours" name="opening_hours" type="text" value="{{ old('opening_hours', $item->opening_hours) }}" placeholder="07.00 - 21.00" maxlength="80" required>
                    </div>
                    <div class="field">
                        <label for="phone">Telepon (opsional)</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $item->phone) }}" maxlength="40">
                    </div>
                    <div class="field field--full">
                        <label for="maps_url">Link Google Maps</label>
                        <input id="maps_url" name="maps_url" type="url" value="{{ old('maps_url', $item->maps_url) }}" placeholder="https://maps.google.com/...">
                    </div>
                    <div class="field">
                        <label for="grabfood_url">Link GrabFood</label>
                        <input id="grabfood_url" name="grabfood_url" type="url" value="{{ old('grabfood_url', $item->grabfood_url) }}">
                    </div>
                    <div class="field">
                        <label for="gofood_url">Link GoFood</label>
                        <input id="gofood_url" name="gofood_url" type="url" value="{{ old('gofood_url', $item->gofood_url) }}">
                    </div>
                    <div class="field">
                        <label for="shopeefood_url">Link ShopeeFood</label>
                        <input id="shopeefood_url" name="shopeefood_url" type="url" value="{{ old('shopeefood_url', $item->shopeefood_url) }}">
                    </div>
                    <div class="field">
                        <label for="latitude">Latitude (opsional)</label>
                        <input id="latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ old('latitude', $item->latitude) }}" placeholder="-6.9073434">
                    </div>
                    <div class="field">
                        <label for="longitude">Longitude (opsional)</label>
                        <input id="longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ old('longitude', $item->longitude) }}" placeholder="107.6257017">
                    </div>
                    <div class="field field--full">
                        <small>Koordinat Google Maps dipakai tombol "Cari outlet terdekat" di website. Klik kanan titik lokasi di Maps → salin angka koordinatnya.</small>
                    </div>
                    <div class="field">
                        <label for="sort_order">Urutan tampil</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                    </div>
                    <div class="field field--full">
                        <label for="image">Foto outlet</label>
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                        <small>
                            @if ($item->photoUrl())
                                Foto tersimpan. Unggah foto baru untuk mengganti (JPG, PNG, atau WebP, maks. 4 MB).
                            @else
                                Belum ada foto. Format JPG, PNG, atau WebP, maks. 4 MB.
                            @endif
                        </small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">{{ $isEdit ? 'Simpan perubahan' : 'Tambah outlet' }}</button>
                    <a class="btn btn--ghost" href="{{ route('admin.outlets.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
