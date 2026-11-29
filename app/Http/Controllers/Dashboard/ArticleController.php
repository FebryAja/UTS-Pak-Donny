<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $articles = Article::query()
            ->with(['category', 'author', 'tags'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, [Article::STATUS_DRAFT, Article::STATUS_PUBLISHED], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.articles.index', compact('articles', 'search', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('create', Article::class);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('dashboard.articles.create', compact('categories', 'tags'));
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $isPublished = $validated['status'] === Article::STATUS_PUBLISHED;

        $article = Article::create([
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $isPublished ? now() : null,
        ]);

        $article->tags()->sync($validated['tags'] ?? []);
        Cache::forget('cyberpost_breaking_news_v2');

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Berita baru berhasil disimpan.');
    }

    public function show(Article $article): View
    {
        Gate::authorize('view', $article);

        $article->load(['category', 'author', 'tags', 'comments']);

        return view('dashboard.articles.show', compact('article'));
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $selectedTagIds = $article->tags()->pluck('tags.id')->all();

        return view('dashboard.articles.edit', compact('article', 'categories', 'tags', 'selectedTagIds'));
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $validated = $request->validated();

        $thumbnailPath = $article->thumbnail;

        if ($request->boolean('remove_thumbnail') && $thumbnailPath) {
            if (! $this->isExternalUrl($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($thumbnailPath && ! $this->isExternalUrl($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $isPublished = $validated['status'] === Article::STATUS_PUBLISHED;
        $publishedAt = $isPublished ? ($article->published_at ?? now()) : null;

        $slug = $article->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $article->id)
            : $article->slug;

        $article->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $publishedAt,
        ]);

        $article->tags()->sync($validated['tags'] ?? []);
        Cache::forget('cyberpost_breaking_news_v2');

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Perubahan berita berhasil disimpan.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        if ($article->thumbnail && ! $this->isExternalUrl($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();
        Cache::forget('cyberpost_breaking_news_v2');

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function isExternalUrl(string $value): bool
    {
        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

        return filter_var($value, FILTER_VALIDATE_URL) !== false
            && in_array($scheme, ['http', 'https'], true);
    }
}
