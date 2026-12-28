<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use App\Models\Category;
use App\Models\Hotspot;
use App\Models\IgEvent;
use App\Models\Outlet;
use App\Models\Product;
use Illuminate\Support\Str;

class LandingController extends Controller
{
    /**
     * Show the SSST Coffee brand landing page.
     */
    public function index()
    {
        $hotspots = Hotspot::orderBy('sort_order', 'asc')->get();

        $categories = Category::with(['menuItems' => function ($q) {
            $q->where('is_available', true)->orderBy('sort_order', 'asc');
        }])->orderBy('sort_order', 'asc')->get();

        $products = Product::where('is_active', true)->get();

        AnalyticsEvent::recordVisit(request());
        foreach ($products as $product) {
            AnalyticsEvent::track('merch_view', ['product_id' => $product->id]);
        }

        $outlets = Outlet::orderBy('sort_order', 'asc')->get();

        // Semua item menu (flat, urut kategori) untuk panel foto interaktif.
        // Foto dicari otomatis di public/images/menu/{slug}.{jpg,jpeg,png,webp}
        // lalu fallback ke nama file yang sama tanpa tanda hubung (mis. essst-a-mer).
        $menuFiles = [];
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            foreach (glob(public_path("images/menu/*.{$ext}")) ?: [] as $f) {
                $menuFiles[] = $f;
            }
        }

        $allItems = $categories->flatMap(function ($cat) use ($menuFiles) {
            return $cat->menuItems->map(function ($item) use ($cat, $menuFiles) {
                $slug = Str::slug($item->name);
                $img = null;

                foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                    $path = public_path("images/menu/{$slug}.{$ext}");
                    if (file_exists($path)) {
                        $img = asset("images/menu/{$slug}.{$ext}") . '?v=' . filemtime($path);
                        break;
                    }
                }

                if (! $img) {
                    $normalized = str_replace('-', '', $slug);
                    foreach ($menuFiles as $file) {
                        $fileSlug = Str::slug(pathinfo($file, PATHINFO_FILENAME));
                        if (str_replace('-', '', $fileSlug) === $normalized) {
                            $img = asset('images/menu/' . basename($file)) . '?v=' . filemtime($file);
                            break;
                        }
                    }
                }

                return [
                    'id' => $item->id,
                    'cat' => $cat->slug,
                    'name' => $item->name,
                    'description' => $item->description ?? '',
                    'img' => $img,
                    'tokopedia_url' => $item->tokopedia_url,
                    'shopee_url' => $item->shopee_url,
                ];
            });
        })->values();

        // Background ilustrasi per section: public/images/background/{Nama}.png
        $sectionBgs = [];
        $bgFiles = [
            'hero' => 'Landing.png',
            'menu' => 'Menu.png',
            'merch' => 'Merch.png',
            'gallery' => 'IG SSST.png',
            'cerita' => 'Cerita.png',
            'outlet' => 'Outlet.png',
            'about' => 'About.png',
        ];
        foreach ($bgFiles as $key => $file) {
            $path = public_path('images/background/' . $file);
            if (file_exists($path)) {
                $sectionBgs[$key] = asset('images/background/' . rawurlencode($file)) . '?v=' . filemtime($path);
            }
        }

        // Galeri menampilkan event-event dari Instagram (dikelola di admin → Event IG).
        $igUrl = 'https://instagram.com/ssstcoffee';
        $gallerySlides = IgEvent::where('is_active', true)
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->get()
            ->map(function (IgEvent $event) use ($igUrl) {
                return [
                    'img' => $event->photoUrl(),
                    'href' => $event->instagramUrl() ?? $igUrl,
                    'label' => $event->dateLabel(),
                    'title' => $event->title,
                    'alt' => $event->title . ' — event SSST Coffee',
                    'pos' => 'center',
                ];
            })
            ->filter(fn ($slide) => $slide['img'] !== null)
            ->values()
            ->all();

        $waEvent = 'https://wa.me/6287156178190?text=' . rawurlencode('Halo SSST! Saya mau tanya soal event / kolaborasi di kedai. Bisa dibantu?');

        // Platform delivery hanya tampil kalau minimal satu outlet punya URL-nya.
        $deliveryPlatforms = collect([
            ['key' => 'grabfood', 'label' => 'GrabFood', 'color' => '#00B14F'],
            ['key' => 'gofood', 'label' => 'GoFood', 'color' => '#E62129'],
            ['key' => 'shopeefood', 'label' => 'ShopeeFood', 'color' => '#F05123'],
        ])->filter(fn ($p) => $outlets->contains(fn ($o) => ! empty($o->{$p['key'] . '_url'})))->values();

        $hoursDisplay = $outlets->first()->opening_hours ?? '07.00 - 22.00';

        $checkoutEnabled = (bool) config('services.checkout.enabled');

        return view('landing', compact(
            'hotspots',
            'categories',
            'products',
            'outlets',
            'allItems',
            'gallerySlides',
            'sectionBgs',
            'igUrl',
            'waEvent',
            'deliveryPlatforms',
            'hoursDisplay',
            'checkoutEnabled'
        ));
    }
}
