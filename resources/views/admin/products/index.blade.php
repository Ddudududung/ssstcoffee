@extends('admin.layout')

@section('title', 'Merch')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Katalog</p>
            <h1>Merch.</h1>
            <p class="page-head__sub">Atur produk, harga, dan foto. Produk tersembunyi tidak muncul di website.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--primary" href="{{ route('admin.products.create') }}">Tambah merch</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel__body panel__body--tight">
            @forelse ($products as $item)
                <div class="row">
                    <div class="thumb">
                        @if ($item->photoUrl())
                            <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}" loading="lazy">
                        @else
                            <span>Tanpa foto</span>
                        @endif
                    </div>
                    <div class="row__main">
                        <div class="row__title">
                            {{ $item->name }}
                            <span class="badge">{{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
                        </div>
                        <div class="row__meta">
                            {{ $item->formatted_price }} · Tokopedia {{ $item->ecomUrl() ? 'aktif' : '—' }}
                        </div>
                    </div>
                    <div class="row__actions">
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.products.edit', $item) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $item) }}" onsubmit="return confirm('Hapus merch ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">
                    <p class="empty__title">Belum ada merch.</p>
                    <p>Tambahkan produk pertama untuk menampilkannya di website.</p>
                    <a class="btn btn--primary btn--sm" href="{{ route('admin.products.create') }}">Tambah merch</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
