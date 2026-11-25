<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Semua pengguna terautentikasi dapat melihat daftar artikel di dashboard.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Admin dapat melihat semua artikel; penulis hanya artikel miliknya sendiri.
     */
    public function view(User $user, Article $article): bool
    {
        return $user->isAdmin() || $article->user_id === $user->id;
    }

    /**
     * Semua pengguna terautentikasi (admin/author) dapat membuat berita.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Admin dapat mengedit semua artikel; penulis hanya artikel miliknya sendiri.
     */
    public function update(User $user, Article $article): bool
    {
        return $user->isAdmin() || $article->user_id === $user->id;
    }

    /**
     * Admin dapat menghapus semua artikel; penulis hanya artikel miliknya sendiri.
     */
    public function delete(User $user, Article $article): bool
    {
        return $user->isAdmin() || $article->user_id === $user->id;
    }
}
