<?php

namespace App\Models;

use App\Models\Concerns\FormatsMedia;
use App\Models\Concerns\HasVisibleScope;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use FormatsMedia, HasFactory, HasVisibleScope;

    protected $fillable = [
        'title',
        'description',
        'image_id',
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

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id', 'id');
    }

    /**
     * Fields sent to the Vue page.
     */
    public function toCard(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'image' => static::mediaPayload($this->image, $this->title),
        ];
    }
}
