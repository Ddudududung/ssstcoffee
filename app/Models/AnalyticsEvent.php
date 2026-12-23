<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AnalyticsEvent extends Model
{
    protected $fillable = [
        'type',
        'source',
        'visitor_key',
        'menu_item_id',
        'product_id',
        'channel',
    ];

    /**
     * Tracking is best-effort: analytics must never break the public page.
     */
    public static function track(string $type, array $attributes = []): void
    {
        try {
            static::create(['type' => $type] + $attributes);
        } catch (\Throwable) {
            // Ignore tracking failures (e.g. database unavailable).
        }
    }

    public static function recordVisit(Request $request): void
    {
        self::track('visit', [
            'source' => self::sourceFrom($request),
            'visitor_key' => self::visitorKey($request),
        ]);
    }

    public static function visitorKey(Request $request): string
    {
        return substr(hash('sha256', session()->getId() . '|' . $request->ip() . '|' . $request->userAgent()), 0, 32);
    }

    private static function sourceFrom(Request $request): string
    {
        $utm = strtolower(trim((string) $request->query('utm_source', '')));
        if ($utm !== '') {
            return substr($utm, 0, 60);
        }

        $host = strtolower((string) parse_url((string) $request->headers->get('referer'), PHP_URL_HOST));

        return match (true) {
            str_contains($host, 'instagram') => 'instagram',
            str_contains($host, 'google') => 'google',
            str_contains($host, 'tokopedia') => 'tokopedia',
            str_contains($host, 'shopee') => 'shopee',
            str_contains($host, 'wa.me'), str_contains($host, 'whatsapp') => 'whatsapp',
            $host !== '' => $host,
            default => 'direct',
        };
    }
}
