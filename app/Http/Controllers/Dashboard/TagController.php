<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-categories-and-tags');

        $tags = Tag::query()
            ->withCount('articles')
            ->orderBy('name')
            ->paginate(12);

        return view('dashboard.tags.index', compact('tags'));
    }

    public function create(): View
    {
        Gate::authorize('manage-categories-and-tags');

        return view('dashboard.tags.create');
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Tag::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()
            ->route('dashboard.tags.index')
            ->with('success', 'Tag baru berhasil ditambahkan.');
    }

    public function edit(Tag $tag): View
    {
        Gate::authorize('manage-categories-and-tags');

        return view('dashboard.tags.edit', compact('tag'));
    }

    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validated();

        $tag->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()
            ->route('dashboard.tags.index')
            ->with('success', 'Tag berhasil diperbarui.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        Gate::authorize('manage-categories-and-tags');

        $tag->articles()->detach();
        $tag->delete();

        return redirect()
            ->route('dashboard.tags.index')
            ->with('success', 'Tag berhasil dihapus.');
    }
}
