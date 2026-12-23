<?php

namespace App\Models;

use App\Services\QrisService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_LABELS = [
        'menunggu_ongkir' => 'Menunggu ongkir',
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'dibayar' => 'Dibayar',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'kedaluwarsa' => 'Kedaluwarsa',
    ];

    protected $fillable = [
        'code',
        'customer_name',
        'phone',
        'method',
        'outlet_name',
        'address',
        'note',
        'subtotal',
        'shipping_cost',
        'total',
        'status',
        'qris_payload',
        'qris_expires_at',
        'paid_at',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'shipping_cost' => 'integer',
        'total' => 'integer',
        'qris_expires_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function nextStatuses(): array
    {
        return match ($this->status) {
            'dibayar' => ['diproses'],
            'diproses' => ['dikirim'],
            default => [],
        };
    }

    public function applyShipping(int $cost): void
    {
        $total = $this->subtotal + $cost;

        $this->fill([
            'shipping_cost' => $cost,
            'total' => $total,
            'qris_payload' => app(QrisService::class)->create($this->code, $total),
            'qris_expires_at' => now()->addMinutes((int) config('services.qris.expiry_minutes', 15)),
            'status' => 'menunggu_pembayaran',
        ])->save();
    }

    /**
     * Expire unpaid QRIS orders past their deadline.
     */
    public static function expireStale(): void
    {
        static::where('status', 'menunggu_pembayaran')
            ->whereNotNull('qris_expires_at')
            ->where('qris_expires_at', '<=', now())
            ->update(['status' => 'kedaluwarsa']);
    }
}
