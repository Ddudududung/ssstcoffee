@extends('admin.layout')

@php
    $isEdit = $item->exists;
    $action = $isEdit ? route('admin.ig-events.update', $item) : route('admin.ig-events.store');
@endphp

@section('title', $isEdit ? 'Ubah event IG' : 'Tambah event IG')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Event IG</p>
            <h1>{{ $isEdit ? 'Ubah event.' : 'Tambah event.' }}</h1>
            <p class="page-head__sub">Tempel link post Instagram dan unggah fotonya. Perubahan langsung tampil di galeri website.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--ghost btn--sm" href="{{ route('admin.ig-events.index') }}">Kembali</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel__body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <div class="form-grid">
                    <div class="field">
                        <label for="title">Nama event</label>
                        <input id="title" name="title" type="text" value="{{ old('title', $item->title) }}" maxlength="120" placeholder="Mis. Launching SSST x Komunitas" required>
                    </div>
                    <div class="field">
                        <label for="event_date">Tanggal event</label>
                        <input id="event_date" name="event_date" type="date" value="{{ old('event_date', $item->event_date?->format('Y-m-d') ?? now()->toDateString()) }}" required>
                        <small>Event dengan tanggal terbaru ditampilkan paling depan.</small>
                    </div>
                    <div class="field field--full">
                        <label for="instagram_url">Link post Instagram (opsional)</label>
                        <input id="instagram_url" name="instagram_url" type="url" value="{{ old('instagram_url', $item->instagram_url) }}" placeholder="https://www.instagram.com/p/...">
                        <small>Salin dari IG (Bagikan → Salin tautan). Kalau kosong, kartu mengarah ke profil @ssstcoffee.</small>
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
                        <label for="image">Foto event</label>
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @unless ($isEdit) required @endunless>
                        <small>
                            @if ($item->photoUrl())
                                Foto tersimpan. Unggah foto baru untuk mengganti (JPG, PNG, atau WebP, maks. 4 MB).
                            @else
                                Pilih foto dari HP/laptop. Format JPG, PNG, atau WebP, maks. 4 MB. Foto akan dikompres otomatis.
                            @endif
                        </small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">{{ $isEdit ? 'Simpan perubahan' : 'Tambah event' }}</button>
                    <a class="btn btn--ghost" href="{{ route('admin.ig-events.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
