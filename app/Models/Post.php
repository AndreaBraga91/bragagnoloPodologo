<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'listing_excerpt',
        'listing_image',
        'detail_image',
        'content',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function relatedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_related', 'post_id', 'related_post_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $outer) {
            $outer->where(function (Builder $q) {
                $q->where('status', 'published')
                  ->where(function (Builder $sub) {
                      $sub->whereNull('published_at')
                          ->orWhere('published_at', '<=', now());
                  });
            })->orWhere(function (Builder $q) {
                $q->where('status', 'scheduled')
                  ->whereNotNull('published_at')
                  ->where('published_at', '<=', now());
            });
        });
    }

    public function isPubliclyVisible(): bool
    {
        if ($this->status === 'published') {
            return is_null($this->published_at) || $this->published_at->lte(now());
        }
        if ($this->status === 'scheduled') {
            return !is_null($this->published_at) && $this->published_at->lte(now());
        }

        return false;
    }

    public function effectiveStatusLabel(): string
    {
        if ($this->isPubliclyVisible()) {
            return 'Pubblicato';
        }
        if ($this->status === 'scheduled') {
            return 'Programmato';
        }

        return 'Bozza';
    }
}
