@extends('admin.layout')

@section('title', 'Ringkasan')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Dashboard</p>
            <h1>Ringkasan.</h1>
            <p class="page-head__sub">Pesanan yang perlu ditindak, pemasukan, dan kunjungan website.</p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--ghost btn--sm" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website ↗</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat__label">Perlu diisi ongkir</div>
            <div class="stat__value">{{ $counts['menunggu_ongkir'] ?? 0 }}</div>
            <div class="stat__note">Pesanan baru menunggu ongkir</div>
        </div>
        <div class="stat">
            <div class="stat__label">Menunggu pembayaran</div>
            <div class="stat__value">{{ $counts['menunggu_pembayaran'] ?? 0 }}</div>
            <div class="stat__note">QRIS aktif, belum dibayar</div>
        </div>
        <div class="stat">
            <div class="stat__label">Pendapatan dibayar</div>
            <div class="stat__value">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            <div class="stat__note">Total pesanan yang sudah dibayar</div>
        </div>
        <div class="stat">
            <div class="stat__label">Pengunjung unik</div>
            <div class="stat__value">{{ number_format($visitors, 0, ',', '.') }}</div>
            <div class="stat__note">Dari seluruh kunjungan website</div>
        </div>
    </div>

    <div class="split split--equal">
        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Pesanan terbaru</h2>
                    <p>Lima pesanan terakhir yang masuk.</p>
                </div>
                <a class="link link--accent" href="{{ route('admin.orders.index') }}">Semua pesanan</a>
            </div>
            <div class="panel__body panel__body--tight">
                @forelse ($recentOrders as $order)
                    <div class="row">
                        <div class="row__main">
                            <div class="row__title">
                                <a class="link" href="{{ route('admin.orders.show', $order) }}">{{ $order->code }}</a>
                                <span class="badge badge--{{ $order->status }}">{{ $order->statusLabel() }}</span>
                            </div>
                            <div class="row__meta">{{ $order->customer_name }} · {{ $order->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="row__actions">
                            <strong>Rp {{ number_format($order->total ?? $order->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <p class="empty__title">Belum ada pesanan.</p>
                        <p>Pesanan dari website akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Status pesanan</h2>
                    <p>Jumlah per status saat ini.</p>
                </div>
            </div>
            <div class="panel__body panel__body--tight">
                @foreach (\App\Models\Order::STATUS_LABELS as $key => $label)
                    <div class="row">
                        <div class="row__main">
                            <div class="row__title"><span class="badge badge--{{ $key }}">{{ $label }}</span></div>
                        </div>
                        <strong>{{ $counts[$key] ?? 0 }}</strong>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="panel mt">
        <div class="panel__body">
            <div class="row" style="border: 0; padding: 0;">
                @foreach ($catalog as $label => $total)
                    <div class="row__main">
                        <div class="row__meta">{{ $label }}</div>
                        <div class="row__title">{{ $total }} item</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
