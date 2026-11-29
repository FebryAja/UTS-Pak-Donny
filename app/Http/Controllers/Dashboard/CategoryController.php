<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-categories-and-tags');

        $categories = Category::query()
            ->withCount('articles')
            ->orderBy('name')
            ->paginate(10);

        return view('dashboard.categories.index', compact('categories'));
    }

    public function create(): View
    {
        Gate::authorize('manage-categories-and-tags');

        return view('dashboard.categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        Cache::forget('cyberpost_nav_categories_v2');

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        Gate::authorize('manage-categories-and-tags');

        return view('dashboard.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        Cache::forget('cyberpost_nav_categories_v2');

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('manage-categories-and-tags');

        if ($category->articles()->exists()) {
            return redirect()
                ->route('dashboard.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki berita terkait.');
        }

        $category->delete();
        Cache::forget('cyberpost_nav_categories_v2');

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
