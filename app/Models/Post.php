<?php

namespace App\Models;

use App\Models\Concerns\FormatsMedia;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    use FormatsMedia, HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'cover_id',
        'is_published',
        'published_at',
        'meta_title',
        'meta_description',
        'canonical_url',
        'noindex',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'noindex' => 'boolean',
        ];
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id', 'id');
    }

    /**
     * Published posts whose date has arrived, newest first.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    /**
     * Summary used by the blog list and the home "Latest posts" section.
     */
    public function toCard(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt ?: Str::limit(strip_tags((string) $this->body), 160),
            'published_at' => $this->published_at?->toDateString(),
            'published_label' => $this->published_at?->format('M j, Y'),
            'cover' => static::mediaPayload($this->cover, $this->title),
        ];
    }
}
