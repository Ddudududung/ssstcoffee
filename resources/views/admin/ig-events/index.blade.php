@extends('admin.layout')

@section('title', 'Event IG')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Galeri</p>
            <h1>Event IG.</h1>
            <p class="page-head__sub">Isi galeri dengan event dari Instagram. Event terbaru otomatis muncul di depan; yang disembunyikan tidak tampil di website.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--primary" href="{{ route('admin.ig-events.create') }}">Tambah event</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel__body panel__body--tight">
            @forelse ($events as $item)
                <div class="row">
                    <div class="thumb">
                        @if ($item->photoUrl())
                            <img src="{{ $item->photoUrl() }}" alt="{{ $item->title }}" loading="lazy">
                        @else
                            <span>Tanpa foto</span>
                        @endif
                    </div>
                    <div class="row__main">
                        <div class="row__title">
                            {{ $item->title }}
                            <span class="badge">{{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
                        </div>
                        <div class="row__meta">
                            {{ $item->event_date->format('d/m/Y') }} · Link IG {{ $item->instagramUrl() ? 'aktif' : 'profil @ssstcoffee' }}
                        </div>
                    </div>
                    <div class="row__actions">
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.ig-events.edit', $item) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.ig-events.destroy', $item) }}" onsubmit="return confirm('Hapus event ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">
                    <p class="empty__title">Belum ada event IG.</p>
                    <p>Unggah foto event dari Instagram supaya galeri di website terisi.</p>
                    <a class="btn btn--primary btn--sm" href="{{ route('admin.ig-events.create') }}">Tambah event</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
