<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tourism;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourismController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.tourism.index', [
            'tourisms' => Tourism::with('category')
                ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q')->trim().'%'))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tourism.form', ['tourism' => new Tourism, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Tourism::create($this->validatedTourism($request));

        return to_route('admin.wisata.index')->with('success', 'Destinasi baru berhasil ditambahkan.');
    }

    public function edit(Tourism $tourism): View
    {
        return view('admin.tourism.form', ['tourism' => $tourism, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Tourism $tourism): RedirectResponse
    {
        $tourism->update($this->validatedTourism($request, $tourism));

        return to_route('admin.wisata.index')->with('success', 'Informasi destinasi berhasil diperbarui.');
    }

    public function destroy(Tourism $tourism): RedirectResponse
    {
        $tourism->delete();

        return to_route('admin.wisata.index')->with('success', 'Destinasi berhasil dihapus.');
    }

    private function validatedTourism(Request $request, ?Tourism $tourism = null): array
    {
        $galleryText = $request->input('gallery_text', '');
        $galleryUrls = collect(preg_split('/\R/u', is_string($galleryText) ? $galleryText : ''))
            ->map(fn (string $url): string => trim($url))
            ->filter()
            ->values()
            ->all();
        $request->merge(['gallery_urls' => $galleryUrls]);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'district' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'ticket_price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
            'map_url' => ['nullable', 'url:http,https', 'max:2048'],
            'gallery_text' => ['nullable', 'string', 'max:12000'],
            'gallery_urls' => ['nullable', 'array', 'max:10'],
            'gallery_urls.*' => ['required', 'url:http,https', 'max:2048'],
            'is_popular' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $suffix = 2;

        while (Tourism::where('slug', $slug)->when($tourism, fn ($query) => $query->where('id', '!=', $tourism->id))->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $validated['slug'] = $slug;
        $validated['gallery'] = $validated['gallery_urls'] ?? [];
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_published'] = $request->boolean('is_published');
        unset($validated['gallery_text'], $validated['gallery_urls']);

        return $validated;
    }
}
