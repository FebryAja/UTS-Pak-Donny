<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CommentController extends Controller
{
    /**
     * Menyimpan komentar pembaca dari halaman detail berita.
     */
    public function storePublic(StoreCommentRequest $request, Article $article): RedirectResponse
    {
        if (! $article->isPublished()) {
            abort(404);
        }

        $validated = $request->validated();

        $article->comments()->create([
            'user_id' => $request->user()?->id,
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'body' => $validated['body'],
            'is_approved' => true,
        ]);

        return redirect()
            ->to(route('articles.show', $article).'#komentar')
            ->with('success', 'Terima kasih! Komentar Anda telah dipublikasikan.');
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $comments = Comment::query()
            ->with(['article', 'user'])
            ->when(! $user->isAdmin(), function ($q) use ($user): void {
                $q->whereHas('article', fn ($a) => $a->where('user_id', $user->id));
            })
            ->latest()
            ->paginate(12);

        return view('dashboard.comments.index', compact('comments'));
    }

    public function edit(Comment $comment): View
    {
        Gate::authorize('moderate-comment', $comment);

        $comment->load('article');

        return view('dashboard.comments.edit', compact('comment'));
    }

    public function update(UpdateCommentRequest $request, Comment $comment): RedirectResponse
    {
        $comment->update($request->validated());

        return redirect()
            ->route('dashboard.comments.index')
            ->with('success', 'Komentar berhasil diperbarui.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('moderate-comment', $comment);

        $comment->delete();

        return redirect()
            ->route('dashboard.comments.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}
