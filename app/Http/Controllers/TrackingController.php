<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use App\Models\MenuItem;
use App\Models\Product;
use Illuminate\Support\Str;

class TrackingController extends Controller
{
    /**
     * Record a marketplace click, then send the visitor to the real store.
     */
    public function menuClick(MenuItem $menuItem, string $channel)
    {
        abort_unless(in_array($channel, ['tokopedia', 'shopee'], true), 404);

        $url = $menuItem->{$channel . '_url'};
        abort_unless(is_string($url) && Str::startsWith($url, ['http://', 'https://']), 404);

        AnalyticsEvent::track('menu_click', [
            'menu_item_id' => $menuItem->id,
            'channel' => $channel,
        ]);

        return redirect()->away($url);
    }

    /**
     * Record a merch click to Tokopedia, then send the visitor straight to the store.
     */
    public function merchClick(Product $product)
    {
        $url = $product->ecomUrl();
        abort_unless($url !== null, 404);

        AnalyticsEvent::track('merch_click', [
            'product_id' => $product->id,
            'channel' => 'tokopedia',
        ]);

        return redirect()->away($url);
    }
}
