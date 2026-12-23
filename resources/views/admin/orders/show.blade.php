@extends('admin.layout')

@section('title', 'Pesanan ' . $order->code)

@section('content')
    @php
        $nextStatuses = $order->nextStatuses();
        $waNumber = preg_replace('/\D/', '', $order->phone);
    @endphp

    <div class="page-head">
        <div class="page-head__main">
            <p class="eyebrow">Detail pesanan</p>
            <h1>{{ $order->code }}</h1>
            <p class="page-head__sub">
                Masuk {{ $order->created_at->format('d/m/Y H:i') }} ·
                <span class="badge badge--{{ $order->status }}">{{ $order->statusLabel() }}</span>
            </p>
        </div>
        <div class="page-head__aside">
            <a class="btn btn--ghost btn--sm" href="{{ route('admin.orders.index') }}">Kembali</a>
        </div>
    </div>

    <div class="split">
        <div class="stack">
            <section class="panel">
                <div class="panel__head">
                    <div><h2>Pembeli</h2></div>
                </div>
                <div class="panel__body">
                    <dl class="dl">
                        <dt>Nama</dt>
                        <dd>{{ $order->customer_name }}</dd>
                        <dt>WhatsApp</dt>
                        <dd><a class="link link--accent" href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener">{{ $order->phone }} ↗</a></dd>
                        <dt>Metode</dt>
                        <dd>{{ $order->method === 'delivery' ? 'Kirim ke alamat' : 'Ambil di outlet' }}</dd>
                        @if ($order->method === 'delivery')
                            <dt>Alamat</dt>
                            <dd>{{ $order->address }}</dd>
                        @else
                            <dt>Outlet</dt>
                            <dd>{{ $order->outlet_name ?: '—' }}</dd>
                        @endif
                        @if ($order->note)
                            <dt>Catatan</dt>
                            <dd>{{ $order->note }}</dd>
                        @endif
                    </dl>
                </div>
            </section>

            <section class="panel">
                <div class="panel__head">
                    <div>
                        <h2>Item</h2>
                        <p>{{ $order->items->sum('qty') }} item</p>
                    </div>
                </div>
                <div class="panel__body panel__body--tight">
                    @foreach ($order->items as $item)
                        <div class="row">
                            <div class="row__main">
                                <div class="row__title">{{ $item->name }} <span class="badge">{{ $item->qty }}×</span></div>
                                <div class="row__meta">Rp {{ number_format($item->price, 0, ',', '.') }} / item</div>
                            </div>
                            <strong>Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach

                    <div class="totals">
                        <div class="totals__line"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                        <div class="totals__line">
                            <span>Ongkir</span>
                            <span>{{ $order->shipping_cost !== null ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'Belum diisi' }}</span>
                        </div>
                        <div class="totals__line totals__line--grand">
                            <span>Total</span>
                            <span>{{ $order->total !== null ? 'Rp ' . number_format($order->total, 0, ',', '.') : '—' }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="stack">
            @if ($order->status === 'menunggu_ongkir')
                <section class="panel panel--aside">
                    <h2>Isi ongkir</h2>
                    <p class="note">Masukkan tarif resmi jasa paket. Setelah disimpan, QRIS dibuat dan ongkir ditambahkan ke total.</p>
                    <form method="POST" action="{{ route('admin.orders.shipping', $order) }}">
                        @csrf
                        @method('PUT')
                        <div class="field">
                            <label for="shipping_cost">Ongkir (Rupiah)</label>
                            <input id="shipping_cost" name="shipping_cost" type="number" min="0" step="500" value="{{ old('shipping_cost', $order->shipping_cost) }}" required>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn--primary">Simpan &amp; buat QRIS</button>
                        </div>
                    </form>
                </section>
            @elseif ($order->status === 'menunggu_pembayaran')
                <section class="panel panel--aside">
                    <h2>Menunggu pembayaran</h2>
                    <p class="note">QRIS berlaku sampai {{ $order->qris_expires_at?->format('d/m/Y H:i') ?? '—' }}. Status berubah otomatis setelah webhook pembayaran terverifikasi.</p>
                    <div class="qris">{{ $order->qris_payload }}</div>
                    <p class="note">Total tagihan: Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                </section>
            @elseif ($nextStatuses)
                <section class="panel panel--aside">
                    <h2>Langkah berikutnya</h2>
                    <p class="note">
                        {{ $order->status === 'dibayar'
                            ? 'Pembayaran diterima. Tandai diproses setelah barang disiapkan.'
                            : 'Pesanan sedang diproses. Tandai dikirim setelah paket diserahkan ke kurir.' }}
                    </p>
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        @method('PUT')
                        @foreach ($nextStatuses as $nextStatus)
                            <button type="submit" name="status" value="{{ $nextStatus }}" class="btn btn--primary">
                                {{ $nextStatus === 'diproses' ? 'Tandai diproses' : 'Tandai dikirim' }}
                            </button>
                        @endforeach
                    </form>
                </section>
            @elseif ($order->status === 'dikirim')
                <section class="panel panel--aside">
                    <h2>Sudah dikirim</h2>
                    <p class="note">Pesanan selesai. Pembayaran tercatat {{ $order->paid_at?->format('d/m/Y H:i') ?? '—' }}.</p>
                </section>
            @elseif ($order->status === 'kedaluwarsa')
                <section class="panel panel--aside">
                    <h2>QRIS kedaluwarsa</h2>
                    <p class="note">Batas waktu pembayaran sudah lewat. Pesanan tidak bisa dibayar lagi; pembeli perlu membuat pesanan baru.</p>
                </section>
            @endif
        </div>
    </div>
@endsection
