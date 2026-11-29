<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\TechNewsApiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly TechNewsApiService $apiService)
    {
    }

    /**
     * Menampilkan halaman utama CyberPost dengan hero landing, headline, berita teknologi, dan live tech wire.
     */
    public function index(Request $request): View
    {
        return $this->renderPortal($request);
    }

    /**
     * Halaman khusus Live Tech Wire dari API berita teknologi gratis (lama & terbaru).
     */
    public function techWire(Request $request): View
    {
        $source = $request->string('source')->toString() ?: 'all';
        $topic = $request->string('topic')->toString() ?: 'cybersecurity';
        $timeframe = $request->string('timeframe')->toString() ?: 'latest';

        $feed = $this->apiService->fetch($source, $topic, $timeframe, 12);
        $categories = $this->sidebarCategories();

        return view('tech-wire', [
            'items' => $feed['items'],
            'apiError' => $feed['error'],
            'error' => $feed['error'],
            'source' => $source,
            'topic' => $topic,
            'timeframe' => $timeframe,
            'topics' => TechNewsApiService::TOPICS,
            'categories' => $categories,
        ]);
    }

    /**
     * Menampilkan daftar berita berdasarkan kategori.
     */
    public function category(Request $request, Category $category): View
    {
        return $this->renderPortal($request, activeCategory: $category);
    }

    /**
     * Menampilkan daftar berita berdasarkan tag.
     */
    public function tag(Request $request, Tag $tag): View
    {
        return $this->renderPortal($request, activeTag: $tag);
    }

    /**
     * Menampilkan detail berita beserta komentar dan berita terkait.
     */
    public function show(Request $request, Article $article): View
    {
        $canPreviewDraft = $request->user()?->can('view', $article) ?? false;

        if (! $article->isPublished() && ! $canPreviewDraft) {
            abort(404);
        }

        if ($article->isPublished()) {
            $sessionKey = "viewed_article_{$article->id}";
            if (! $request->session()->has($sessionKey)) {
                $article->increment('views');
                $request->session()->put($sessionKey, true);
            }
        }

        $article->load(['author', 'category', 'tags', 'approvedComments.user']);

        $relatedArticles = Article::query()
            ->published()
            ->with(['category', 'author'])
            ->where('category_id', $article->category_id)
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $categories = $this->sidebarCategories();
        $popularArticles = $this->popularArticles();

        return view('articles.show', compact(
            'article',
            'relatedArticles',
            'categories',
            'popularArticles'
        ));
    }

    /**
     * Helper terpadu untuk merender beranda, arsip kategori, dan arsip tag.
     */
    private function renderPortal(
        Request $request,
        ?Category $activeCategory = null,
        ?Tag $activeTag = null
    ): View {
        $filters = [
            'q' => $request->string('q')->trim()->toString() ?: null,
            'category' => $activeCategory?->slug ?? ($request->string('category')->trim()->toString() ?: null),
            'tag' => $activeTag?->slug ?? ($request->string('tag')->trim()->toString() ?: null),
        ];

        $hasActiveFilters = collect($filters)->filter()->isNotEmpty();

        $featuredArticle = null;
        if (! $hasActiveFilters) {
            $featuredArticle = Article::query()
                ->published()
                ->with(['category', 'author', 'tags'])
                ->orderByDesc('is_featured')
                ->latest('published_at')
                ->first();
        }

        $articles = Article::query()
            ->published()
            ->with(['category', 'author', 'tags'])
            ->withCount('approvedComments')
            ->filter($filters)
            ->when($featuredArticle, fn ($q) => $q->whereKeyNot($featuredArticle->id))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = $this->sidebarCategories();
        $tags = Tag::query()
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();
        $popularArticles = $this->popularArticles();

        $apiFeed = ! $hasActiveFilters
            ? $this->apiService->fetch(
                source: $request->string('wire_source')->toString() ?: 'devto',
                topic: 'cybersecurity',
                timeframe: $request->string('wire_time')->toString() ?: 'latest',
                limit: 4
            )
            : ['items' => [], 'error' => null];

        return view('home', compact(
            'featuredArticle',
            'articles',
            'categories',
            'tags',
            'popularArticles',
            'activeCategory',
            'activeTag',
            'filters',
            'apiFeed'
        ));
    }

    private function sidebarCategories()
    {
        return Category::query()
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();
    }

    private function popularArticles()
    {
        return Article::query()
            ->published()
            ->with('category')
            ->orderByDesc('views')
            ->limit(5)
            ->get();
    }
}
