<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\TechNewsApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApiNewsController extends Controller
{
    public function __construct(
        protected TechNewsApiService $apiService
    ) {}

    /**
     * Halaman kurasi & impor multi-API di Dashboard Redaksi.
     */
    public function index(Request $request): View
    {
        $source = (string) $request->query('source', 'all');
        $topic = (string) $request->query('topic', 'cybersecurity');
        $timeframe = (string) $request->query('timeframe', 'latest');

        $result = $this->apiService->fetch($source, $topic, $timeframe, 12);

        $items = $result['items'];
        $error = $result['error'];
        $sources = TechNewsApiService::SOURCES;
        $topics = TechNewsApiService::TOPICS;
        $categories = Category::orderBy('name')->get();
        $feedUrls = collect($items)->pluck('url')->filter()->unique()->values();
        $importedUrls = Schema::hasColumn('articles', 'source_url') && $feedUrls->isNotEmpty()
            ? Article::whereIn('source_url', $feedUrls->all())->pluck('source_url')->flip()
            : collect();

        $viewName = view()->exists('dashboard.api-news.index')
            ? 'dashboard.api-news.index'
            : 'dashboard.tech-wire';

        return view($viewName, [
            'items' => $items,
            'articles' => $items,
            'error' => $error,
            'sources' => $sources,
            'topics' => $topics,
            'categories' => $categories,
            'importedUrls' => $importedUrls,
            'source' => $source,
            'selectedSource' => $source,
            'topic' => $topic,
            'selectedTopic' => $topic,
            'timeframe' => $timeframe,
            'selectedTimeframe' => $timeframe,
        ]);
    }

    /**
     * Membaca berita dari API secara langsung di dalam halaman CyberPost.
     */
    public function show(string $source, string $id): View
    {
        $article = $this->apiService->fetchReaderDetail($source, $id);

        abort_if(! $article, 404, 'Artikel Tech Wire tidak ditemukan atau sumber API sedang tidak merespons.');

        return view('tech-wire.show', compact('article'));
    }

    /**
     * Mengimpor berita pilihan dari API ke database artikel CyberPost.
     */
    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:500'],
            'source_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:500'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'source' => ['nullable', 'string', 'max:120'],
            'source_name' => ['nullable', 'string', 'max:120'],
            'source_key' => ['nullable', 'in:devto,hn,lobsters'],
            'external_id' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_-]{1,64}$/'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:draft,published'],
            'tags' => ['nullable', 'string', 'max:500'],
        ]);

        $rawSourceUrl = $validated['source_url'] ?? $validated['url'] ?? null;
        $sourceUrl = $rawSourceUrl ? trim($rawSourceUrl) : null;

        // Jika artikel dengan URL sumber ini sudah pernah diimpor, buka langsung editornya
        if ($sourceUrl && Schema::hasColumn('articles', 'source_url')) {
            $existing = Article::where('source_url', $sourceUrl)->first();
            if ($existing) {
                return redirect()
                    ->route('dashboard.articles.edit', $existing)
                    ->with('info', 'Berita ini sudah pernah diimpor sebelumnya. Anda diarahkan ke halaman sunting artikel.');
            }
        }

        // Ambil konten lengkap dari API jika tersedia
        $content = trim((string) ($validated['content'] ?? ''));
        if ($content === '' && ! empty($validated['source_key']) && ! empty($validated['external_id'])) {
            $detail = $this->apiService->fetchReaderDetail($validated['source_key'], $validated['external_id']);
            if (! empty($detail['body_markdown'])) {
                $content = $detail['body_markdown'];
            }
        }

        $safeTitle = Str::limit(trim($validated['title']), 200, '');
        $excerpt = trim((string) ($validated['excerpt'] ?? ''));
        if ($excerpt === '') {
            $excerpt = Str::limit(strip_tags($content ?: $safeTitle), 180);
        } else {
            $excerpt = Str::limit($excerpt, 500, '');
        }

        if ($content === '') {
            $content = $excerpt . "\n\nSumber referensi: " . ($sourceUrl ?? $validated['source_name'] ?? $validated['source'] ?? 'Tech Wire API');
        }

        $categoryId = $validated['category_id'] ?? Category::first()?->id;
        abort_if(! $categoryId, 422, 'Buat minimal satu kategori terlebih dahulu sebelum mengimpor berita.');

        $baseSlug = Str::limit(Str::slug($safeTitle) ?: 'artikel-api', 200, '');
        $slug = $baseSlug . '-' . Str::lower(Str::random(5));
        $status = $validated['status'] ?? 'published';
        $sourceName = Str::limit(
            trim((string) ($validated['source_name'] ?? $validated['source'] ?? 'Tech Wire API')),
            100,
            ''
        );

        $article = new Article();
        $article->user_id = $request->user()->id;
        $article->category_id = $categoryId;
        $article->title = $safeTitle;
        $article->slug = $slug;
        $article->excerpt = $excerpt;
        $article->content = $content;

        if (Schema::hasColumn('articles', 'status')) {
            $article->status = $status;
        }
        if (Schema::hasColumn('articles', 'published_at')) {
            $article->published_at = $status === 'published' ? now() : null;
        }
        if (Schema::hasColumn('articles', 'source_name')) {
            $article->source_name = $sourceName;
        }
        if (Schema::hasColumn('articles', 'source_url') && $sourceUrl) {
            $article->source_url = $sourceUrl;
        }
        if (! empty($validated['image']) && strlen($validated['image']) <= 255) {
            foreach (['featured_image', 'thumbnail', 'image', 'cover_image'] as $imgCol) {
                if (Schema::hasColumn('articles', $imgCol)) {
                    $article->{$imgCol} = $validated['image'];
                    break;
                }
            }
        }

        $article->save();

        if (! empty($validated['tags'])) {
            $tagIds = collect(explode(',', $validated['tags']))
                ->map(fn (string $t) => trim($t))
                ->filter()
                ->take(5)
                ->map(function (string $tagName) {
                    $tagName = Str::limit($tagName, 60, '');
                    $tagSlug = Str::limit(Str::slug($tagName), 80, '');
                    if ($tagSlug === '') {
                        return null;
                    }

                    return Tag::firstOrCreate(['slug' => $tagSlug], ['name' => $tagName])->id;
                })
                ->filter()
                ->values()
                ->all();

            if (! empty($tagIds)) {
                $article->tags()->sync($tagIds);
            }
        }

        Cache::forget('cyberpost_breaking_news_v2');

        // Jika form memilih tetap di halaman kurasi API, beri pesan + link ke artikel
        if ($request->boolean('stay')) {
            return redirect()
                ->route('dashboard.api-news.index', $request->only(['source', 'topic', 'timeframe']))
                ->with('success', "Berhasil mengimpor \"{$article->title}\" ke CyberPost!");
        }

        // Default: langsung buka halaman sunting artikel hasil impor di CyberPost
        return redirect()
            ->route('dashboard.articles.edit', $article)
            ->with('success', 'Berita API berhasil dimuat ke CyberPost! Silakan tinjau atau sesuaikan isi artikel.');
    }
}