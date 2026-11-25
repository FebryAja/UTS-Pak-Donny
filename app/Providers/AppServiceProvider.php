<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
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
    }
}
