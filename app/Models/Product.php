<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'tokopedia_id',
        'name',
        'slug',
        'description',
        'price',
        'po_starts_at',
        'po_ends_at',
        'image_url',
        'tokopedia_url',
        'is_active',
        'last_synced_at',
    ];

    protected $casts = [
        'price' => 'integer',
        'po_starts_at' => 'datetime',
        'po_ends_at' => 'datetime',
        'is_active' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function isPoOpen(): bool
    {
        $now = now();

        return (! $this->po_starts_at || $now->gte($this->po_starts_at))
            && (! $this->po_ends_at || $now->lte($this->po_ends_at));
    }

    public function poPeriodLabel(): ?string
    {
        if (! $this->po_starts_at && ! $this->po_ends_at) {
            return null;
        }

        $start = $this->po_starts_at?->format('j/n/Y') ?? 'sekarang';
        $end = $this->po_ends_at?->format('j/n/Y') ?? 'selama persediaan';

        return "PO {$start} – {$end}";
    }

    public function photoUrl(): ?string
    {
        return \App\Support\ImageStore::url('merch', \Illuminate\Support\Str::slug($this->name));
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(AnalyticsEvent::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
