<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        Order::expireStale();

        $status = (string) $request->query('status', '');
        if (! array_key_exists($status, Order::STATUS_LABELS)) {
            $status = '';
        }

        $orders = Order::withSum('items', 'qty')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $counts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'status', 'counts'));
    }

    public function show(Order $order)
    {
        Order::expireStale();
        $order->refresh()->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function updateShipping(Request $request, Order $order)
    {
        if ($order->status !== 'menunggu_ongkir') {
            return back()->with('error', 'Ongkir hanya bisa diisi saat status menunggu ongkir.');
        }

        $data = $request->validate([
            'shipping_cost' => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);

        $order->applyShipping((int) $data['shipping_cost']);

        return back()->with('success', 'Ongkir disimpan. QRIS dibuat, status menjadi menunggu pembayaran.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
        ]);

        if (! in_array($data['status'], $order->nextStatuses(), true)) {
            return back()->with('error', 'Status tidak bisa diubah ke langkah itu.');
        }

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Status pesanan diperbarui menjadi ' . $order->statusLabel() . '.');
    }
}
