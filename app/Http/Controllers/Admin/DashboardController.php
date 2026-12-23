<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        Order::expireStale();

        $counts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $revenue = (int) Order::whereNotNull('paid_at')->sum('total');
        $visitors = AnalyticsEvent::where('type', 'visit')->distinct('visitor_key')->count('visitor_key');
        $recentOrders = Order::latest()->limit(5)->get();
        $catalog = [
            'Menu' => MenuItem::count(),
            'Merch' => Product::count(),
            'Outlet' => Outlet::count(),
        ];

        return view('admin.dashboard', compact('counts', 'revenue', 'visitors', 'recentOrders', 'catalog'));
    }
}
