<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'opening_hours',
        'phone',
        'maps_url',
        'grabfood_url',
        'gofood_url',
        'shopeefood_url',
        'latitude',
        'longitude',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'latitude'   => 'float',
        'longitude'  => 'float',
    ];

    public function photoUrl(): ?string
    {
        return \App\Support\ImageStore::url('outlets', \Illuminate\Support\Str::slug($this->name));
    }
}
