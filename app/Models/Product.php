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
        'image_url',
        'tokopedia_url',
        'is_active',
        'last_synced_at',
    ];

    protected $casts = [
        'price' => 'integer',
        'is_active' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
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
