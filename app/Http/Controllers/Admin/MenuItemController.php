<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuItemController extends Controller
{
    public function index()
    {
        $categories = Category::with('menuItems')->orderBy('sort_order')->get();

        return view('admin.menu-items.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.menu-items.form', [
            'item' => new MenuItem(['is_available' => true]),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $item = MenuItem::create($data);

        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'menu', $this->slug($item));
        }

        return redirect()->route('admin.menu-items.index')->with('success', "Menu {$item->name} ditambahkan.");
    }

    public function edit(MenuItem $menuItem)
    {
        return view('admin.menu-items.form', [
            'item' => $menuItem,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $this->validated($request);
        $oldSlug = $this->slug($menuItem);

        $menuItem->update($data);
        $newSlug = $this->slug($menuItem);

        if ($oldSlug !== $newSlug) {
            ImageStore::rename('menu', $oldSlug, $newSlug);
        }
        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'menu', $newSlug);
        }

        return redirect()->route('admin.menu-items.index')->with('success', "Menu {$menuItem->name} diperbarui.");
    }

    public function destroy(MenuItem $menuItem)
    {
        $name = $menuItem->name;
        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')->with('success', "Menu {$name} dihapus.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_ice' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'price_hot' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'price_half_liter' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'price_one_liter' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'tokopedia_url' => ['nullable', 'url', 'max:255'],
            'shopee_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($data['image']);
        $data['is_available'] = $request->boolean('is_available');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function slug(MenuItem $item): string
    {
        return Str::slug($item->name) ?: 'menu-' . $item->id;
    }
}
