@extends('admin.layout')

@section('title', 'Outlet')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Katalog</p>
            <h1>Outlet.</h1>
            <p class="page-head__sub">Ubah alamat, jam buka, foto, dan link Maps. Tombol Maps hanya tampil jika link diisi.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--primary" href="{{ route('admin.outlets.create') }}">Tambah outlet</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel__body panel__body--tight">
            @forelse ($outlets as $item)
                <div class="row">
                    <div class="thumb">
                        @if ($item->photoUrl())
                            <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}" loading="lazy">
                        @else
                            <span>Tanpa foto</span>
                        @endif
                    </div>
                    <div class="row__main">
                        <div class="row__title">{{ $item->name }} <span class="badge">{{ $item->city }}</span></div>
                        <div class="row__meta">{{ $item->address }}</div>
                        <div class="row__meta">{{ $item->opening_hours }} · Urutan {{ $item->sort_order }}</div>
                    </div>
                    <div class="row__actions">
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.outlets.edit', $item) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.outlets.destroy', $item) }}" onsubmit="return confirm('Hapus outlet ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">
                    <p class="empty__title">Belum ada outlet.</p>
                    <p>Tambahkan outlet pertama agar tampil di halaman utama.</p>
                    <a class="btn btn--primary btn--sm" href="{{ route('admin.outlets.create') }}">Tambah outlet</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
