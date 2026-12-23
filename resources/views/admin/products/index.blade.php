@extends('admin.layout')

@section('title', 'Merch')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Katalog</p>
            <h1>Merch.</h1>
            <p class="page-head__sub">Atur produk, harga, foto, dan periode pre-order. Produk tersembunyi tidak muncul di website.</p>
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
                            <span class="badge {{ $item->isPoOpen() ? 'badge--dibayar' : 'badge--kedaluwarsa' }}">{{ $item->isPoOpen() ? 'PO buka' : 'PO tutup' }}</span>
                        </div>
                        <div class="row__meta">
                            {{ $item->formatted_price }} · {{ $item->poPeriodLabel() ?? 'PO selalu dibuka' }}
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
                    <p>Tambahkan produk pertama untuk mulai membuka pre-order.</p>
                    <a class="btn btn--primary btn--sm" href="{{ route('admin.products.create') }}">Tambah merch</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
