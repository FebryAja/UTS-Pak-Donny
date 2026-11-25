<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $articleBaseQuery = Article::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id));

        $commentBaseQuery = Comment::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->whereHas('article', fn ($a) => $a->where('user_id', $user->id)));

        $stats = [
            'total_articles' => (clone $articleBaseQuery)->count(),
            'published_articles' => (clone $articleBaseQuery)->where('status', Article::STATUS_PUBLISHED)->count(),
            'draft_articles' => (clone $articleBaseQuery)->where('status', Article::STATUS_DRAFT)->count(),
            'total_views' => (clone $articleBaseQuery)->sum('views'),
            'total_categories' => Category::count(),
            'total_tags' => Tag::count(),
            'total_comments' => (clone $commentBaseQuery)->count(),
            'api_articles' => (clone $articleBaseQuery)->whereNotNull('source_url')->count(),
        ];

        $categoriesBreakdown = Category::query()
            ->withCount([
                'articles' => fn ($q) => $q->when(! $user->isAdmin(), fn ($a) => $a->where('user_id', $user->id)),
            ])
            ->withSum([
                'articles' => fn ($q) => $q->when(! $user->isAdmin(), fn ($a) => $a->where('user_id', $user->id)),
            ], 'views')
            ->orderBy('name')
            ->get();

        $chartData = [
            'labels' => $categoriesBreakdown->pluck('name')->values()->all(),
            'articleCounts' => $categoriesBreakdown->pluck('articles_count')->map(fn ($v) => (int) $v)->values()->all(),
            'viewCounts' => $categoriesBreakdown->pluck('articles_sum_views')->map(fn ($v) => (int) ($v ?? 0))->values()->all(),
            'statusCounts' => [
                $stats['published_articles'],
                $stats['draft_articles'],
            ],
        ];

        $topArticles = (clone $articleBaseQuery)
            ->with('category')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        $recentArticles = (clone $articleBaseQuery)
            ->with(['category', 'author'])
            ->latest()
            ->limit(5)
            ->get();

        $recentComments = (clone $commentBaseQuery)
            ->with('article')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'chartData',
            'topArticles',
            'recentArticles',
            'recentComments'
        ));
    }
}
