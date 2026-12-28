<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OutletController extends Controller
{
    public function index()
    {
        $outlets = Outlet::orderBy('sort_order')->get();

        return view('admin.outlets.index', compact('outlets'));
    }

    public function create()
    {
        return view('admin.outlets.form', ['item' => new Outlet(['city' => 'Bandung', 'opening_hours' => '07.00 - 21.00'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $item = Outlet::create($data);

        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'outlets', $this->slug($item));
        }

        return redirect()->route('admin.outlets.index')->with('success', "Outlet {$item->name} ditambahkan.");
    }

    public function edit(Outlet $outlet)
    {
        return view('admin.outlets.form', ['item' => $outlet]);
    }

    public function update(Request $request, Outlet $outlet)
    {
        $data = $this->validated($request);
        $oldSlug = $this->slug($outlet);

        $outlet->update($data);
        $newSlug = $this->slug($outlet);

        if ($oldSlug !== $newSlug) {
            ImageStore::rename('outlets', $oldSlug, $newSlug);
        }
        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'outlets', $newSlug);
        }

        return redirect()->route('admin.outlets.index')->with('success', "Outlet {$outlet->name} diperbarui.");
    }

    public function destroy(Outlet $outlet)
    {
        $name = $outlet->name;
        $outlet->delete();

        return redirect()->route('admin.outlets.index')->with('success', "Outlet {$name} dihapus.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:80'],
            'opening_hours' => ['required', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:40'],
            'maps_url' => ['nullable', 'url', 'max:255'],
            'grabfood_url' => ['nullable', 'url', 'max:255'],
            'gofood_url' => ['nullable', 'url', 'max:255'],
            'shopeefood_url' => ['nullable', 'url', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($data['image']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function slug(Outlet $item): string
    {
        return Str::slug($item->name) ?: 'outlet-' . $item->id;
    }
}
