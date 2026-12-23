@extends('admin.layout')

@section('title', 'Analytics')

@section('content')
    @php $totalClicks = $clicks->flatten()->sum('total'); @endphp

    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Data</p>
            <h1>Analytics.</h1>
            <p class="page-head__sub">Kunjungan website, minat merch, dan klik menu ke marketplace.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat__label">Total kunjungan</div>
            <div class="stat__value">{{ number_format($visitTotal, 0, ',', '.') }}</div>
            <div class="stat__note">Semua kunjungan halaman utama</div>
        </div>
        <div class="stat">
            <div class="stat__label">Pengunjung unik</div>
            <div class="stat__value">{{ number_format($uniqueVisitors, 0, ',', '.') }}</div>
            <div class="stat__note">Dihitung dari sesi dan perangkat</div>
        </div>
        <div class="stat">
            <div class="stat__label">Klik ke marketplace</div>
            <div class="stat__value">{{ number_format($totalClicks, 0, ',', '.') }}</div>
            <div class="stat__note">Tokopedia dan Shopee</div>
        </div>
        <div class="stat">
            <div class="stat__label">Merch dilihat</div>
            <div class="stat__value">{{ number_format($views->sum(), 0, ',', '.') }}</div>
            <div class="stat__note">Total tampilan produk</div>
        </div>
    </div>

    <div class="stack">
        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Sumber kunjungan</h2>
                    <p>Kunjungan dan pengunjung unik per sumber.</p>
                </div>
            </div>
            <div class="panel__body">
                @forelse ($sources as $source)
                    <div class="bar-row">
                        <div class="bar-row__top">
                            <strong>{{ $source->source ?: 'direct' }}</strong>
                            <span>{{ $source->visits }} kunjungan · {{ $source->visitors }} unik</span>
                        </div>
                        <div class="bar">
                            <div class="bar__fill" style="width: {{ max(4, (int) round($source->visits / $maxVisits * 100)) }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <p class="empty__title">Belum ada kunjungan tercatat.</p>
                        <p>Buka halaman utama website untuk mulai mencatat.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Klik menu kopi</h2>
                    <p>Klik menuju marketplace per menu.</p>
                </div>
                <label class="limit">
                    <span>Tampilkan</span>
                    <select data-table-limit="#menu-clicks-table" aria-label="Jumlah baris klik menu">
                        <option value="5" selected>5</option>
                        <option value="10">10</option>
                        <option value="all">Semua</option>
                    </select>
                </label>
            </div>
            <div class="panel__body panel__body--tight">
                <div class="table-wrap">
                    <table class="data-table" id="menu-clicks-table">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Kategori</th>
                                <th class="num">Tokopedia</th>
                                <th class="num">Shopee</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menuItems as $item)
                                @php
                                    $itemClicks = $clicks->get($item->id, collect());
                                    $tokopedia = $itemClicks->firstWhere('channel', 'tokopedia')?->total ?? 0;
                                    $shopee = $itemClicks->firstWhere('channel', 'shopee')?->total ?? 0;
                                @endphp
                                <tr>
                                    <td><span class="data-table__main">{{ $item->name }}</span></td>
                                    <td class="muted">{{ $item->category->name ?? '—' }}</td>
                                    <td class="num">{{ $tokopedia }}</td>
                                    <td class="num">{{ $shopee }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="empty">Belum ada menu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <section class="panel">
        <div class="panel__head">
            <div>
                <h2>Performa merch</h2>
                <p>Dilihat, dipesan, dan dibayar per produk.</p>
            </div>
        </div>
        <div class="panel__body panel__body--tight">
            @forelse ($products as $product)
                <div class="row">
                    <div class="thumb">
                        @if ($product->photoUrl())
                            <img src="{{ $product->photoUrl() }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <span>Tanpa foto</span>
                        @endif
                    </div>
                    <div class="row__main">
                        <div class="row__title">{{ $product->name }}</div>
                        <div class="row__meta">{{ $product->formatted_price }} · {{ $product->is_active ? 'Tampil' : 'Disembunyikan' }}</div>
                    </div>
                    <div class="row__actions">
                        <span class="badge">Dilihat {{ $views[$product->id] ?? 0 }}</span>
                        <span class="badge">Dipesan {{ $ordered[$product->id] ?? 0 }}</span>
                        <span class="badge badge--dibayar">Dibayar {{ $paid[$product->id] ?? 0 }}</span>
                    </div>
                </div>
            @empty
                <div class="empty">Belum ada merch.</div>
            @endforelse
        </div>
    </section>
    <script>
        (() => {
            document.querySelectorAll('[data-table-limit]').forEach((select) => {
                const rows = [...document.querySelectorAll(`${select.dataset.tableLimit} tbody tr`)];
                const apply = () => {
                    const limit = select.value === 'all' ? rows.length : Number(select.value);
                    rows.forEach((row, index) => { row.hidden = index >= limit; });
                };
                select.addEventListener('change', apply);
                apply();
            });
        })();
    </script>
@endsection
