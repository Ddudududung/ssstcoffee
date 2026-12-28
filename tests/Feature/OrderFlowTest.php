<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Checkout website dimatikan default; tes alur order dijalankan saat flag aktif.
        config(['services.checkout.enabled' => true]);
    }

    public function test_checkout_is_disabled_by_default(): void
    {
        config(['services.checkout.enabled' => false]);

        $this->postJson('/pesanan', $this->payload($this->product()))->assertNotFound();
        $this->assertDatabaseCount('orders', 0);
    }

    private function product(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Tumbler Uji',
            'slug' => 'tumbler-uji-' . uniqid(),
            'description' => 'Tumbler uji.',
            'price' => 100000,
            'is_active' => true,
        ], $overrides));
    }

    private function payload(Product $product, int $qty = 2): array
    {
        return [
            'customer' => [
                'name' => 'Raka Pratama',
                'phone' => '081234567890',
                'address' => 'Jl. Uji No. 1, Bandung 40123',
                'note' => 'Warna hitam',
            ],
            'items' => [
                ['id' => $product->id, 'qty' => $qty, 'price' => 1],
            ],
        ];
    }

    private function createOrder(Product $product): Order
    {
        $this->postJson('/pesanan', $this->payload($product))->assertCreated();
        $code = Order::firstOrFail()->code;

        return Order::where('code', $code)->firstOrFail();
    }

    private function webhook(string $body, ?string $secret = 'test-secret'): \Illuminate\Testing\TestResponse
    {
        return $this->call('POST', '/webhook/payment', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_SSST_SIGNATURE' => hash_hmac('sha256', $body, (string) $secret),
        ], $body);
    }

    public function test_order_flows_from_checkout_to_shipped(): void
    {
        $product = $this->product();
        $admin = User::factory()->create();
        config(['services.qris.webhook_secret' => 'test-secret']);

        $this->postJson('/pesanan', $this->payload($product))
            ->assertCreated()
            ->assertJsonPath('ok', true);

        $order = Order::with('items')->firstOrFail();
        $this->assertStringStartsWith('SSST-', $order->code);
        $this->assertSame('menunggu_ongkir', $order->status);
        $this->assertSame(200000, $order->subtotal);
        $this->assertNull($order->total);
        $this->assertSame(2, $order->items->first()->qty);
        $this->assertSame('Raka Pratama', $order->customer_name);

        // Admin fills shipping cost -> QRIS created, status waits for payment.
        $this->actingAs($admin)->put(route('admin.orders.shipping', $order), ['shipping_cost' => 25000])
            ->assertRedirect();
        $order->refresh();
        $this->assertSame('menunggu_pembayaran', $order->status);
        $this->assertSame(225000, $order->total);
        $this->assertStringContainsString((string) $order->total, (string) $order->qris_payload);
        $this->assertNotNull($order->qris_expires_at);

        // Admin cannot mark paid manually.
        $this->actingAs($admin)->put(route('admin.orders.status', $order), ['status' => 'dibayar'])
            ->assertSessionHas('error');
        $this->assertSame('menunggu_pembayaran', $order->fresh()->status);

        // Verified webhook marks the order paid.
        $body = json_encode(['order_code' => $order->code, 'status' => 'paid']);
        $this->webhook($body)->assertOk()->assertJsonPath('status', 'dibayar');
        $this->assertSame('dibayar', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);

        // Admin processes and ships.
        $this->actingAs($admin)->put(route('admin.orders.status', $order), ['status' => 'diproses'])->assertRedirect();
        $this->assertSame('diproses', $order->fresh()->status);
        $this->actingAs($admin)->put(route('admin.orders.status', $order), ['status' => 'dikirim'])->assertRedirect();
        $this->assertSame('dikirim', $order->fresh()->status);

        $this->actingAs($admin)->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee($order->code)
            ->assertSee('Raka Pratama')
            ->assertSee('Tumbler Uji');
    }

    public function test_order_rejected_when_product_inactive(): void
    {
        $inactive = $this->product(['name' => 'Nonaktif', 'slug' => 'nonaktif', 'is_active' => false]);

        $this->postJson('/pesanan', $this->payload($inactive))->assertStatus(422);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_requires_delivery_address(): void
    {
        $payload = $this->payload($this->product());
        unset($payload['customer']['address']);

        $this->postJson('/pesanan', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('customer.address');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_webhook_requires_valid_signature_and_expired_qris_cannot_be_paid(): void
    {
        config(['services.qris.webhook_secret' => 'test-secret']);
        $admin = User::factory()->create();
        $order = $this->createOrder($this->product());

        $this->actingAs($admin)->put(route('admin.orders.shipping', $order), ['shipping_cost' => 10000]);
        $order->refresh();

        $body = json_encode(['order_code' => $order->code, 'status' => 'paid']);

        $this->webhook($body, 'secret-salah')->assertForbidden();
        $this->assertSame('menunggu_pembayaran', $order->fresh()->status);

        // Past the QRIS deadline: webhook reports expiry instead of paid.
        $order->update(['qris_expires_at' => now()->subMinute()]);
        $this->webhook($body)->assertOk()->assertJsonPath('status', 'kedaluwarsa');
        $order->refresh();
        $this->assertSame('kedaluwarsa', $order->status);
        $this->assertNull($order->paid_at);

        // Scheduled expiry command also closes stale QRIS orders.
        $order->update(['status' => 'menunggu_pembayaran', 'qris_expires_at' => now()->subMinute()]);
        $this->artisan('orders:expire')->assertSuccessful();
        $this->assertSame('kedaluwarsa', $order->fresh()->status);
    }
}
