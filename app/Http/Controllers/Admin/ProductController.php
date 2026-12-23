<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderByDesc('is_active')->orderBy('name')->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form', ['item' => new Product(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $item = Product::create($data + ['slug' => $this->uniqueSlug($data['name'])]);

        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'merch', $this->slug($item));
        }

        return redirect()->route('admin.products.index')->with('success', "Merch {$item->name} ditambahkan.");
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['item' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        $oldSlug = $this->slug($product);

        $product->update($data + ['slug' => $this->uniqueSlug($data['name'], $product)]);
        $newSlug = $this->slug($product);

        if ($oldSlug !== $newSlug) {
            ImageStore::rename('merch', $oldSlug, $newSlug);
        }
        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'merch', $newSlug);
        }

        return redirect()->route('admin.products.index')->with('success', "Merch {$product->name} diperbarui.");
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Merch {$name} dihapus.");
    }

    private function validated(Request $request): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:0', 'max:999999999'],
            'po_starts_at' => ['nullable', 'date'],
            'po_ends_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
        if ($request->filled('po_starts_at')) {
            $rules['po_ends_at'][] = 'after_or_equal:po_starts_at';
        }

        $data = $request->validate($rules);
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function slug(Product $item): string
    {
        return Str::slug($item->name) ?: 'merch-' . $item->id;
    }

    private function uniqueSlug(string $name, ?Product $ignore = null): string
    {
        $base = Str::slug($name) ?: 'merch';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->when($ignore, fn ($q) => $q->whereKeyNot($ignore->id))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
