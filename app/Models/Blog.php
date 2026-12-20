<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Blog extends Model
{
    /** Review workflow: writers submit, editors/admins publish or reject. */
    public const STATUSES = [
        'draft' => 'Draft',
        'pending' => 'Waiting for review',
        'published' => 'Published',
        'rejected' => 'Needs changes',
    ];

    protected $fillable = ['user_id', 'category_id', 'title', 'image', 'description', 'status', 'review_note', 'published_at'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Blog $blog) {
            if ($blog->status === 'published' && ! $blog->published_at) {
                $blog->published_at = now();
            }
        });
    }

    /** Only posts that passed review are shown on the website. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
