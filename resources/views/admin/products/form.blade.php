@extends('admin.layout')

@php
    $isEdit = $item->exists;
    $action = $isEdit ? route('admin.products.update', $item) : route('admin.products.store');
@endphp

@section('title', $isEdit ? 'Ubah merch' : 'Tambah merch')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Merch</p>
            <h1>{{ $isEdit ? 'Ubah merch.' : 'Tambah merch.' }}</h1>
            <p class="page-head__sub">Atur nama, harga, deskripsi, dan foto merch.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--ghost btn--sm" href="{{ route('admin.products.index') }}">Kembali</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel__body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nama merch</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" maxlength="120" required>
                    </div>
                    <div class="field">
                        <label for="price">Harga (Rupiah)</label>
                        <input id="price" name="price" type="number" min="0" step="1000" value="{{ old('price', $item->price) }}" required>
                    </div>
                    <div class="field field--full">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" maxlength="1000">{{ old('description', $item->description) }}</textarea>
                    </div>
                    <div class="field field--full">
                        <label for="tokopedia_url">Link Tokopedia (opsional)</label>
                        <input id="tokopedia_url" name="tokopedia_url" type="url" value="{{ old('tokopedia_url', $item->tokopedia_url) }}" placeholder="https://www.tokopedia.com/...">
                        <small>Kalau diisi, tombol di website langsung mengarah ke link ini. Kalau kosong, tombol tidak ditampilkan.</small>
                    </div>

                    <div class="field">
                        <span>Status</span>
                        <input type="hidden" name="is_active" value="0">
                        <label class="check">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))>
                            <span>Tampilkan di website</span>
                        </label>
                    </div>

                    <div class="field field--full">
                        <label for="image">Foto merch</label>
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                        <small>
                            @if ($item->photoUrl())
                                Foto tersimpan. Unggah foto baru untuk mengganti (JPG, PNG, atau WebP, maks. 4 MB).
                            @else
                                Belum ada foto. Format JPG, PNG, atau WebP, maks. 4 MB. Latar netral terang disarankan.
                            @endif
                        </small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">{{ $isEdit ? 'Simpan perubahan' : 'Tambah merch' }}</button>
                    <a class="btn btn--ghost" href="{{ route('admin.products.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
