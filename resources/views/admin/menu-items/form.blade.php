@extends('admin.layout')

@php
    $isEdit = $item->exists;
    $action = $isEdit ? route('admin.menu-items.update', $item) : route('admin.menu-items.store');
@endphp

@section('title', $isEdit ? 'Ubah menu' : 'Tambah menu')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Menu kopi</p>
            <h1>{{ $isEdit ? 'Ubah menu.' : 'Tambah menu.' }}</h1>
            <p class="page-head__sub">{{ $isEdit ? 'Perbarui data, foto, atau link marketplace menu ini.' : 'Menu baru langsung tampil di halaman utama jika ditandai tampil.' }}</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--ghost btn--sm" href="{{ route('admin.menu-items.index') }}">Kembali</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel__body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nama menu</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" maxlength="120" required>
                    </div>
                    <div class="field">
                        <label for="category_id">Kategori</label>
                        <select id="category_id" name="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $item->category_id) === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field field--full">
                        <label for="description">Deskripsi singkat</label>
                        <textarea id="description" name="description" maxlength="1000">{{ old('description', $item->description) }}</textarea>
                    </div>

                    <div class="field">
                        <label for="price_ice">Harga dingin (ribuan)</label>
                        <input id="price_ice" name="price_ice" type="number" min="0" step="1" value="{{ old('price_ice', $item->price_ice) }}">
                        <small>Contoh: 20 = Rp 20.000. Kosongkan jika tidak tersedia.</small>
                    </div>
                    <div class="field">
                        <label for="price_hot">Harga panas (ribuan)</label>
                        <input id="price_hot" name="price_hot" type="number" min="0" step="1" value="{{ old('price_hot', $item->price_hot) }}">
                    </div>
                    <div class="field">
                        <label for="price_half_liter">Harga 500 ml (ribuan)</label>
                        <input id="price_half_liter" name="price_half_liter" type="number" min="0" step="1" value="{{ old('price_half_liter', $item->price_half_liter) }}">
                    </div>
                    <div class="field">
                        <label for="price_one_liter">Harga 1 liter (ribuan)</label>
                        <input id="price_one_liter" name="price_one_liter" type="number" min="0" step="1" value="{{ old('price_one_liter', $item->price_one_liter) }}">
                    </div>

                    <div class="field">
                        <label for="tokopedia_url">Link Tokopedia</label>
                        <input id="tokopedia_url" name="tokopedia_url" type="url" value="{{ old('tokopedia_url', $item->tokopedia_url) }}" placeholder="https://www.tokopedia.com/...">
                        <small>Kosongkan jika belum ada. Tombol tidak ditampilkan.</small>
                    </div>
                    <div class="field">
                        <label for="shopee_url">Link Shopee</label>
                        <input id="shopee_url" name="shopee_url" type="url" value="{{ old('shopee_url', $item->shopee_url) }}" placeholder="https://shopee.co.id/...">
                    </div>

                    <div class="field">
                        <label for="sort_order">Urutan tampil</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                    </div>
                    <div class="field">
                        <span>Status</span>
                        <input type="hidden" name="is_available" value="0">
                        <label class="check">
                            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $item->is_available))>
                            <span>Tampilkan di website</span>
                        </label>
                    </div>

                    <div class="field field--full">
                        <label for="image">Foto menu</label>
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
                    <button type="submit" class="btn btn--primary">{{ $isEdit ? 'Simpan perubahan' : 'Tambah menu' }}</button>
                    <a class="btn btn--ghost" href="{{ route('admin.menu-items.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
