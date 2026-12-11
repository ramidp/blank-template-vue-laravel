<?php

namespace App\Models;

use App\Models\Concerns\FormatsMedia;
use App\Models\Concerns\HasVisibleScope;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    use FormatsMedia, HasFactory, HasVisibleScope;

    protected $fillable = [
        'quote',
        'author_name',
        'author_role',
        'rating',
        'avatar_id',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'avatar_id', 'id');
    }

    /**
     * Two-letter initials, shown when there is no avatar.
     */
    protected function initials(): Attribute
    {
        return Attribute::get(fn (): string => Str::of($this->author_name)
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
            ->implode(''));
    }

    public function toCard(): array
    {
        return [
            'id' => $this->id,
            'quote' => $this->quote,
            'author_name' => $this->author_name,
            'author_role' => $this->author_role,
            'rating' => $this->rating,
            'initials' => $this->initials,
            'avatar' => static::mediaPayload($this->avatar, $this->author_name),
        ];
    }
}
