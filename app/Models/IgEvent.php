<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IgEvent extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'event_date',
        'instagram_url',
        'is_active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function photoUrl(): ?string
    {
        return $this->slug ? \App\Support\ImageStore::url('ig-events', $this->slug) : null;
    }

    /**
     * Link post Instagram yang valid (http/https), atau null bila belum diisi.
     */
    public function instagramUrl(): ?string
    {
        $url = trim((string) $this->instagram_url);

        return filter_var($url, FILTER_VALIDATE_URL)
            && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)
            ? $url
            : null;
    }

    public function dateLabel(): string
    {
        return 'Event · ' . ($this->event_date?->format('d/m/Y') ?? '-');
    }
}
