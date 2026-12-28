<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IgEvent;
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IgEventController extends Controller
{
    public function index()
    {
        $events = IgEvent::orderByDesc('event_date')->orderByDesc('id')->get();

        return view('admin.ig-events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.ig-events.form', ['item' => new IgEvent(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $item = IgEvent::create($data);

        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'ig-events', $item->slug);
        }

        return redirect()->route('admin.ig-events.index')->with('success', "Event {$item->title} ditambahkan.");
    }

    public function edit(IgEvent $igEvent)
    {
        return view('admin.ig-events.form', ['item' => $igEvent]);
    }

    public function update(Request $request, IgEvent $igEvent)
    {
        $data = $this->validated($request, false);
        $igEvent->update($data);

        if ($request->hasFile('image')) {
            ImageStore::store($request->file('image'), 'ig-events', $igEvent->slug);
        }

        return redirect()->route('admin.ig-events.index')->with('success', "Event {$igEvent->title} diperbarui.");
    }

    public function destroy(IgEvent $igEvent)
    {
        $title = $igEvent->title;
        $slug = $igEvent->slug;
        $igEvent->delete();
        ImageStore::delete('ig-events', $slug);

        return redirect()->route('admin.ig-events.index')->with('success', "Event {$title} dihapus.");
    }

    private function validated(Request $request, bool $requireImage): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'event_date' => ['required', 'date'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'image' => $requireImage
                ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']
                : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['instagram_url'] = isset($data['instagram_url']) ? (trim($data['instagram_url']) ?: null) : null;

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $i = 2;

        while (IgEvent::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
