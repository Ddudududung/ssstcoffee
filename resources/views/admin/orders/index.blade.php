@extends('admin.layout')

@section('title', 'Pesanan')

@section('content')
    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Penjualan</p>
            <h1>Pesanan merch.</h1>
            <p class="page-head__sub">Isi ongkir untuk membuat QRIS, lalu proses sampai dikirim. Status dibayar hanya dari payment gateway.</p>
        </div>
    </div>

    <nav class="filters" aria-label="Filter status pesanan">
        <a class="filter {{ $status === '' ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}">Semua ({{ $counts->sum() }})</a>
        @foreach (\App\Models\Order::STATUS_LABELS as $key => $label)
            <a class="filter {{ $status === $key ? 'is-active' : '' }}" href="{{ route('admin.orders.index', ['status' => $key]) }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
        @endforeach
    </nav>

    <section class="panel">
        <div class="panel__body panel__body--tight">
            @forelse ($orders as $order)
                <div class="row">
                    <div class="row__main">
                        <div class="row__title">
                            <a class="link" href="{{ route('admin.orders.show', $order) }}">{{ $order->code }}</a>
                            <span class="badge badge--{{ $order->status }}">{{ $order->statusLabel() }}</span>
                        </div>
                        <div class="row__meta">
                            {{ $order->customer_name }} · {{ $order->phone }} · {{ $order->items_sum_qty ?? 0 }} item · {{ $order->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <div class="row__actions">
                        <strong>Rp {{ number_format($order->total ?? $order->subtotal, 0, ',', '.') }}</strong>
                        <a class="btn btn--ghost btn--sm" href="{{ route('admin.orders.show', $order) }}">Detail</a>
                    </div>
                </div>
            @empty
                <div class="empty">
                    <p class="empty__title">Belum ada pesanan{{ $status !== '' ? ' di status ini' : '' }}.</p>
                    <p>Pesanan baru dari website akan masuk ke daftar ini.</p>
                </div>
            @endforelse
        </div>
    </section>

    @if ($orders->hasPages())
        <nav class="pager" aria-label="Halaman pesanan">
            @if ($orders->onFirstPage())
                <span></span>
            @else
                <a href="{{ $orders->previousPageUrl() }}">← Sebelumnya</a>
            @endif
            <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
            @if ($orders->hasMorePages())
                <a href="{{ $orders->nextPageUrl() }}">Berikutnya →</a>
            @else
                <span></span>
            @endif
        </nav>
    @endif
@endsection
