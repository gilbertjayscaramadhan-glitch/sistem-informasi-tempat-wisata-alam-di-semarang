<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('tourisms')->orderBy('name')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validatedCategory($request));

        return to_route('admin.kategori.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validatedCategory($request, $category));

        return to_route('admin.kategori.index')->with('success', 'Perubahan kategori berhasil disimpan.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->tourisms()->exists()) {
            return back()->with('error', 'Kategori ini masih dipakai oleh destinasi. Hapus atau pindahkan destinasi tersebut sebelum menghapus kategori.');
        }

        $category->delete();

        return to_route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validatedCategory(Request $request, ?Category $category = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $suffix = 2;

        while (Category::where('slug', $slug)->when($category, fn ($query) => $query->where('id', '!=', $category->id))->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $validated['slug'] = $slug;

        return $validated;
    }
}
