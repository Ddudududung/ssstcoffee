<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\MenuItem;
use App\Models\OrderItem;
use App\Models\Product;

class AnalyticsController extends Controller
{
    public function index()
    {
        $visitTotal = AnalyticsEvent::where('type', 'visit')->count();
        $uniqueVisitors = AnalyticsEvent::where('type', 'visit')->distinct('visitor_key')->count('visitor_key');
        $sources = AnalyticsEvent::where('type', 'visit')
            ->selectRaw('source, COUNT(*) as visits, COUNT(DISTINCT visitor_key) as visitors')
            ->groupBy('source')
            ->orderByDesc('visits')
            ->get();
        $maxVisits = max(1, (int) $sources->max('visits'));

        $products = Product::orderBy('name')->get();
        $views = AnalyticsEvent::where('type', 'merch_view')
            ->selectRaw('product_id, COUNT(*) as total')
            ->groupBy('product_id')
            ->pluck('total', 'product_id');
        $ordered = OrderItem::whereNotNull('product_id')
            ->selectRaw('product_id, SUM(qty) as total')
            ->groupBy('product_id')
            ->pluck('total', 'product_id');
        $paid = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotNull('orders.paid_at')
            ->whereNotNull('order_items.product_id')
            ->selectRaw('order_items.product_id, SUM(order_items.qty) as total')
            ->groupBy('order_items.product_id')
            ->pluck('total', 'product_id');

        $menuItems = MenuItem::with('category')->orderBy('category_id')->orderBy('sort_order')->get();
        $clicks = AnalyticsEvent::where('type', 'menu_click')
            ->selectRaw('menu_item_id, channel, COUNT(*) as total')
            ->groupBy('menu_item_id', 'channel')
            ->get()
            ->groupBy('menu_item_id');

        return view('admin.analytics.index', compact(
            'visitTotal', 'uniqueVisitors', 'sources', 'maxVisits',
            'products', 'views', 'ordered', 'paid',
            'menuItems', 'clicks'
        ));
    }
}
