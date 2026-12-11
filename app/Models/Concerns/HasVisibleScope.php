<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * For ordered, hideable content: is_active + sort_order columns.
 */
trait HasVisibleScope
{
    /**
     * Active rows ordered by sort_order (then id for stable ties).
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
