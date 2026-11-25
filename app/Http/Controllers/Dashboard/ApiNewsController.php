<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\TechNewsApiService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApiNewsController extends Controller
{
    public function __construct(private readonly TechNewsApiService $apiService)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('sync-api-news');

        $source = $request->string('source')->toString() ?: 'devto';
        $topic = $request->string('topic')->toString() ?: 'cybersecurity';
        $timeframe = $request->string('timeframe')->toString() ?: 'latest';

        $result = $this->apiService->fetch($source, $topic, $timeframe, 12);
        $categories = Category::orderBy('name')->get();

        $importedUrls = Article::query()
            ->whereNotNull('source_url')
            ->pluck('source_url')
            ->flip();

        return view('dashboard.api-news.index', [
            'items' => $result['items'],
            'apiError' => $result['error'],
            'source' => $source,
            'topic' => $topic,
            'timeframe' => $timeframe,
            'topics' => TechNewsApiService::TOPICS,
            'categories' => $categories,
            'importedUrls' => $importedUrls,
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        Gate::authorize('sync-api-news');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['required', 'string', 'max:500'],
            'source_url' => ['required', 'url', 'max:500'],
            'source_name' => ['required', 'string', 'max:100'],
            'source_key' => ['nullable', 'string', 'max:20'],
            'external_id' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'url', 'max:500'],
            'published_at' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'status' => ['required', 'in:draft,published'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        if (Article::where('source_url', $validated['source_url'])->exists()) {
            return back()->with('warning', 'Berita dari tautan sumber tersebut sudah pernah diimpor ke database.');
        }

        $content = null;
        if (($validated['source_key'] ?? '') === 'devto' && ! empty($validated['external_id'])) {
            $content = $this->apiService->fetchDevToDetail($validated['external_id']);
        }

        if (! $content) {
            $content = $validated['excerpt']."\n\nSumber asli berita teknologi: ".$validated['source_url'];
        }

        $publishedAt = $validated['status'] === Article::STATUS_PUBLISHED
            ? (! empty($validated['published_at']) ? Carbon::parse($validated['published_at']) : now())
            : null;

        $article = Article::create([
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'excerpt' => $validated['excerpt'],
            'content' => $content,
            'thumbnail' => $validated['image'] ?? null,
            'source_name' => $validated['source_name'],
            'source_url' => $validated['source_url'],
            'status' => $validated['status'],
            'is_featured' => false,
            'published_at' => $publishedAt,
        ]);

        if (! empty($validated['tags'])) {
            $tagIds = collect(explode(',', $validated['tags']))
                ->map(fn (string $t) => trim($t))
                ->filter()
                ->take(4)
                ->map(function (string $tagName): int {
                    $slug = Str::slug($tagName);

                    return Tag::firstOrCreate(
                        ['slug' => $slug],
                        ['name' => Str::title($tagName)]
                    )->id;
                })
                ->all();

            $article->tags()->sync($tagIds);
        }

        return back()->with('success', "Berita \"{$article->title}\" berhasil diimpor ke database!");
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'tech-news';
        $slug = $baseSlug;
        $counter = 1;

        while (Article::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
