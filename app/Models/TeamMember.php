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

class TeamMember extends Model
{
    use FormatsMedia, HasFactory, HasVisibleScope;

    protected $fillable = [
        'name',
        'role',
        'bio',
        'photo_id',
        'linkedin_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_id', 'id');
    }

    /**
     * Two-letter initials, shown when there is no photo.
     */
    protected function initials(): Attribute
    {
        return Attribute::get(fn (): string => Str::of($this->name)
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
            'name' => $this->name,
            'role' => $this->role,
            'bio' => $this->bio,
            'linkedin_url' => $this->linkedin_url,
            'initials' => $this->initials,
            'photo' => static::mediaPayload($this->photo, $this->name),
        ];
    }
}
