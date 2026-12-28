<?php

namespace Tests\Feature;

use App\Models\AnalyticsEvent;
use App\Models\Category;
use App\Models\IgEvent;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => 'admin@ssst.local', 'password' => 'rahasia']);
    }

    public function test_guest_is_sent_to_admin_login_and_can_sign_in(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk()->assertSee('Masuk ke dashboard.');

        $admin = $this->admin();
        $this->post('/admin/login', ['email' => 'admin@ssst.local', 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->post('/admin/login', ['email' => 'admin@ssst.local', 'password' => 'rahasia'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertOk()->assertSee('Ringkasan.');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_can_crud_menu_items_with_photo_and_links(): void
    {
        $category = Category::create(['name' => 'Kopi', 'slug' => 'kopi', 'sort_order' => 1]);
        $admin = $this->admin();
        $path = public_path('images/menu/tes-upload-menu.jpg');

        try {
            $this->actingAs($admin)->post(route('admin.menu-items.store'), [
                'category_id' => $category->id,
                'name' => 'Tes Upload Menu',
                'description' => 'Deskripsi singkat.',
                'price_ice' => 20,
                'price_hot' => 18,
                'tokopedia_url' => 'https://www.tokopedia.com/ssst',
                'shopee_url' => 'https://shopee.co.id/ssst',
                'sort_order' => 3,
                'is_available' => '1',
                'image' => UploadedFile::fake()->image('kopi.jpg', 800, 600),
            ])->assertRedirect(route('admin.menu-items.index'));

            $item = MenuItem::where('name', 'Tes Upload Menu')->firstOrFail();
            $this->assertTrue($item->is_available);
            $this->assertSame('https://shopee.co.id/ssst', $item->shopee_url);
            $this->assertFileExists($path);

            $this->get(route('admin.menu-items.index'))->assertOk()->assertSee('Tes Upload Menu');

            $this->put(route('admin.menu-items.update', $item), [
                'category_id' => $category->id,
                'name' => 'Tes Upload Menu',
                'description' => 'Deskripsi baru.',
                'price_ice' => 22,
                'tokopedia_url' => '',
                'shopee_url' => '',
                'is_available' => '0',
                'sort_order' => 4,
            ])->assertRedirect(route('admin.menu-items.index'));

            $item->refresh();
            $this->assertFalse($item->is_available);
            $this->assertSame(22, $item->price_ice);
            $this->assertNull($item->tokopedia_url);

            $this->delete(route('admin.menu-items.destroy', $item))->assertRedirect(route('admin.menu-items.index'));
            $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);
        } finally {
            @unlink($path);
        }
    }

    public function test_admin_can_crud_products_outlets_and_view_pages(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Tumbler Tes',
            'description' => 'Tumbler uji.',
            'price' => 99000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Tumbler Tes')->firstOrFail();
        $this->assertSame('tumbler-tes', $product->slug);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Tumbler Tes Ubah',
            'price' => 109000,
            'is_active' => '0',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame(109000, $product->price);
        $this->assertFalse($product->is_active);
        $this->assertSame('tumbler-tes-ubah', $product->slug);

        $this->actingAs($admin)->post(route('admin.outlets.store'), [
            'name' => 'Outlet Tes',
            'address' => 'Jl. Uji No. 1, Bandung',
            'city' => 'Bandung',
            'opening_hours' => '08.00 - 20.00',
            'maps_url' => 'https://maps.google.com/?q=Bandung',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.outlets.index'));

        $outlet = Outlet::where('name', 'Outlet Tes')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.outlets.update', $outlet), [
            'name' => 'Outlet Tes',
            'address' => 'Jl. Uji No. 2, Bandung',
            'city' => 'Bandung',
            'opening_hours' => '09.00 - 19.00',
            'sort_order' => 3,
        ])->assertRedirect(route('admin.outlets.index'));
        $this->assertSame('Jl. Uji No. 2, Bandung', $outlet->fresh()->address);

        foreach ([
            route('admin.products.index'),
            route('admin.products.edit', $product),
            route('admin.outlets.index'),
            route('admin.outlets.edit', $outlet),
            route('admin.menu-items.create'),
            route('admin.orders.index'),
            route('admin.analytics.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));
        $this->actingAs($admin)->delete(route('admin.outlets.destroy', $outlet))->assertRedirect(route('admin.outlets.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('outlets', ['id' => $outlet->id]);
    }

    public function test_analytics_page_counts_visits_sources_and_menu_clicks(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Kopi', 'slug' => 'kopi', 'sort_order' => 1]);
        $item = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Kopi Uji',
            'tokopedia_url' => 'https://www.tokopedia.com/ssst-kopi',
            'is_available' => true,
        ]);

        AnalyticsEvent::recordVisit(request()->merge(['utm_source' => 'instagram']));

        $this->get(route('menu.click', [$item, 'tokopedia']))
            ->assertRedirect('https://www.tokopedia.com/ssst-kopi');
        $this->assertDatabaseHas('analytics_events', [
            'type' => 'menu_click',
            'menu_item_id' => $item->id,
            'channel' => 'tokopedia',
        ]);

        $noLink = MenuItem::create(['category_id' => $category->id, 'name' => 'Tanpa Link', 'is_available' => true]);
        $this->get(route('menu.click', [$noLink, 'shopee']))->assertNotFound();

        $this->actingAs($admin)->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertSee('instagram')
            ->assertSee('Kopi Uji');
    }

    public function test_admin_can_manage_ig_events_shown_in_gallery(): void
    {
        $admin = $this->admin();
        $path = public_path('images/ig-events/event-uji.jpg');

        try {
            $this->actingAs($admin)->get(route('admin.ig-events.create'))->assertOk();
            $this->actingAs($admin)->get(route('admin.ig-events.index'))->assertOk();

            $this->actingAs($admin)->post(route('admin.ig-events.store'), [
                'title' => 'Event Uji',
                'event_date' => '2026-12-28',
                'instagram_url' => 'https://www.instagram.com/p/tes-event/',
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('event.jpg', 800, 600),
            ])->assertRedirect(route('admin.ig-events.index'));

            $event = IgEvent::where('title', 'Event Uji')->firstOrFail();
            $this->assertSame('event-uji', $event->slug);
            $this->assertFileExists($path);

            $this->get('/')
                ->assertOk()
                ->assertSee('Event Uji')
                ->assertSee('https://www.instagram.com/p/tes-event/', false)
                ->assertSee('data-nearest-trigger', false);

            $this->actingAs($admin)->put(route('admin.ig-events.update', $event), [
                'title' => 'Event Uji Ubah',
                'event_date' => '2026-12-28',
                'instagram_url' => '',
                'is_active' => '0',
            ])->assertRedirect(route('admin.ig-events.index'));

            $event->refresh();
            $this->assertFalse($event->is_active);
            $this->assertNull($event->instagram_url);
            $this->get('/')->assertOk()->assertDontSee('Event Uji Ubah');

            $this->actingAs($admin)->delete(route('admin.ig-events.destroy', $event))
                ->assertRedirect(route('admin.ig-events.index'));
            $this->assertDatabaseMissing('ig_events', ['id' => $event->id]);
            $this->assertFileDoesNotExist($path);
        } finally {
            @unlink($path);
        }
    }
}
