<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Article::class, ArticlePolicy::class);

        Gate::define('manage-categories-and-tags', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('sync-api-news', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('moderate-comment', function (User $user, Comment $comment): bool {
            return $user->isAdmin() || $comment->article?->user_id === $user->id;
        });

        View::composer('*', function ($view) {
            $breakingArticles = collect();
            $categories = collect();

            if (Schema::hasTable('articles')) {
                $breakingArticleData = Cache::remember(
                    'cyberpost_breaking_news_v2',
                    now()->addMinutes(5),
                    function () {
                        $query = Article::query();

                        if (Schema::hasColumn('articles', 'status')) {
                            $query->where('status', 'published');
                        } elseif (Schema::hasColumn('articles', 'is_published')) {
                            $query->where('is_published', true);
                        }

                        if (Schema::hasColumn('articles', 'published_at')) {
                            $query->whereNotNull('published_at')
                                ->where('published_at', '<=', now());
                        }

                        $orderCol = Schema::hasColumn('articles', 'published_at') ? 'published_at' : 'created_at';

                        return $query->latest($orderCol)
                            ->take(6)
                            ->get(['id', 'title', 'slug'])
                            ->toArray();
                    }
                );
                $breakingArticles = Article::hydrate($breakingArticleData);
            }

            if (Schema::hasTable('categories')) {
                $categoryData = Cache::remember(
                    'cyberpost_nav_categories_v2',
                    now()->addMinutes(15),
                    function () {
                        return Category::orderBy('name')->get()->toArray();
                    }
                );
                $categories = Category::hydrate($categoryData);
            }

            $view->with('breakingArticles', $breakingArticles);
            if (! array_key_exists('categories', $view->getData())) {
                $view->with('categories', $categories);
            }
        });

        View::composer('layouts.dashboard', function ($view) {
            $user = auth()->user();
            if ($user && Schema::hasTable('comments')) {
                $totalComments = Comment::query()
                    ->when(! $user->isAdmin(), fn ($q) => $q->whereHas('article', fn ($a) => $a->where('user_id', $user->id)))
                    ->count();
                $view->with('totalComments', $totalComments);
            }
        });
    }
}