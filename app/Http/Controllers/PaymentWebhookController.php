<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    /**
     * Verified payment gateway callback: the only way an order becomes "Dibayar".
     */
    public function handle(Request $request)
    {
        $secret = (string) config('services.qris.webhook_secret');
        if ($secret === '') {
            return response()->json(['message' => 'Webhook belum dikonfigurasi.'], 503);
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        if (! hash_equals($expected, (string) $request->header('X-SSST-Signature'))) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $data = $request->validate([
            'order_code' => ['required', 'string'],
            'status' => ['required', 'in:paid'],
        ]);

        $order = Order::where('code', $data['order_code'])->first();
        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order->status === 'menunggu_pembayaran') {
            if ($order->qris_expires_at && $order->qris_expires_at->isPast()) {
                $order->update(['status' => 'kedaluwarsa']);
            } else {
                $order->update(['status' => 'dibayar', 'paid_at' => now()]);
            }
        }

        return response()->json(['ok' => true, 'status' => $order->fresh()->status]);
    }
}
