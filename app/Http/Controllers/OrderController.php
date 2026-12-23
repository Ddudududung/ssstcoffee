<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Create a merch pre-order from the landing checkout.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer.name' => ['required', 'string', 'min:2', 'max:120'],
            'customer.phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{9,25}$/'],
            'customer.method' => ['required', 'in:pickup,delivery'],
            'customer.outlet' => ['nullable', 'string', 'max:120'],
            'customer.address' => ['nullable', 'string', 'max:500', 'required_if:customer.method,delivery'],
            'customer.note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $products = Product::whereIn('id', collect($data['items'])->pluck('id')->all())->get()->keyBy('id');
        $lines = [];
        $subtotal = 0;

        foreach ($data['items'] as $row) {
            $product = $products->get((int) $row['id']);

            if (! $product || ! $product->is_active) {
                throw ValidationException::withMessages(['items' => 'Ada produk yang sudah tidak tersedia.']);
            }

            if (! $product->isPoOpen()) {
                throw ValidationException::withMessages(['items' => "Pre-order {$product->name} sedang ditutup."]);
            }

            $qty = (int) $row['qty'];
            $lines[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => $qty,
            ];
            $subtotal += $product->price * $qty;
        }

        $customer = $data['customer'];

        $order = DB::transaction(function () use ($customer, $lines, $subtotal) {
            // shortcut: 4-digit code space (9000 codes); widen when order volume approaches it
            do {
                $code = 'SSST-' . random_int(1000, 9999);
            } while (Order::where('code', $code)->exists());

            $order = Order::create([
                'code' => $code,
                'customer_name' => $customer['name'],
                'phone' => $customer['phone'],
                'method' => $customer['method'],
                'outlet_name' => $customer['outlet'] ?? null,
                'address' => $customer['address'] ?? null,
                'note' => $customer['note'] ?? null,
                'subtotal' => $subtotal,
                'status' => 'menunggu_ongkir',
            ]);

            $order->items()->createMany($lines);

            return $order;
        });

        return response()->json([
            'ok' => true,
            'code' => $order->code,
            'status' => $order->statusLabel(),
        ], 201);
    }
}
