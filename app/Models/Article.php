<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id',
    'category_id',
    'title',
    'slug',
    'excerpt',
    'content',
    'thumbnail',
    'source_name',
    'source_url',
    'status',
    'is_featured',
    'views',
    'published_at',
])]
class Article extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('is_approved', true)->latest();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when($filters['q'] ?? null, function (Builder $q, string $search): void {
            $q->where(function (Builder $inner) use ($search): void {
                $inner->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        });

        $query->when($filters['category'] ?? null, function (Builder $q, string $categorySlug): void {
            $q->whereHas('category', fn (Builder $cat) => $cat->where('slug', $categorySlug));
        });

        $query->when($filters['tag'] ?? null, function (Builder $q, string $tagSlug): void {
            $q->whereHas('tags', fn (Builder $tag) => $tag->where('slug', $tagSlug));
        });

        return $query;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->thumbnail) {
            return null;
        }

        if ($this->isSafeHttpUrl($this->thumbnail)) {
            return $this->thumbnail;
        }

        return Storage::url($this->thumbnail);
    }

    public function getSafeSourceUrlAttribute(): ?string
    {
        if (! $this->source_url) {
            return null;
        }

        $trimmed = trim($this->source_url);

        return $this->isSafeHttpUrl($trimmed) ? $trimmed : null;
    }

    private function isSafeHttpUrl(string $url): bool
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return filter_var($url, FILTER_VALIDATE_URL) !== false
            && in_array($scheme, ['http', 'https'], true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
