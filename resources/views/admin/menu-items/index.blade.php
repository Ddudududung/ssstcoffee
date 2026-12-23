@extends('admin.layout')

@section('title', 'Menu kopi')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Katalog</p>
            <h1>Menu kopi.</h1>
            <p class="page-head__sub">Tambah, ubah, sembunyikan, atau hapus menu. Tombol marketplace hanya tampil di website jika link diisi.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--primary" href="{{ route('admin.menu-items.create') }}">Tambah menu</a>
        </div>
    </div>

    @php $totalItems = $categories->sum(fn ($category) => $category->menuItems->count()); @endphp

    @if ($totalItems === 0)
        <div class="panel">
            <div class="empty">
                <p class="empty__title">Belum ada menu.</p>
                <p>Tambahkan menu pertama agar tampil di halaman utama.</p>
                <a class="btn btn--primary btn--sm" href="{{ route('admin.menu-items.create') }}">Tambah menu</a>
            </div>
        </div>
    @else
        @foreach ($categories as $category)
            @if ($category->menuItems->isNotEmpty())
                <section class="panel">
                    <div class="panel__head">
                        <div>
                            <h2>{{ $category->name }}</h2>
                            <p>{{ $category->menuItems->count() }} menu</p>
                        </div>
                    </div>
                    <div class="panel__body panel__body--tight">
                        @foreach ($category->menuItems as $item)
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
                                        <span class="badge">{{ $item->is_available ? 'Tampil' : 'Disembunyikan' }}</span>
                                    </div>
                                    <div class="row__meta">
                                        @if ($item->description){{ \Illuminate\Support\Str::limit($item->description, 90) }} · @endif
                                        Urutan {{ $item->sort_order }} · Tokopedia {{ $item->tokopedia_url ? 'aktif' : '—' }} · Shopee {{ $item->shopee_url ? 'aktif' : '—' }}
                                    </div>
                                </div>
                                <div class="row__actions">
                                    <a class="btn btn--ghost btn--sm" href="{{ route('admin.menu-items.edit', $item) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" onsubmit="return confirm('Hapus menu ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
    @endif
@endsection
