<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * SEO overrides for one URL path, edited in Filament > SEO > Pages.
 */
class PageSeo extends Model
{
    public const CACHE_KEY = 'page_seos';

    protected $fillable = [
        'path',
        'title',
        'description',
        'og_image',
        'canonical_url',
        'noindex',
    ];

    protected function casts(): array
    {
        return [
            'noindex' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Paths are stored as "/", "/privacy", "/blog/my-post" (no domain, no trailing slash)
        static::saving(function (PageSeo $page): void {
            $page->path = self::normalizePath($page->path);
        });

        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    public static function normalizePath(?string $path): string
    {
        $path = (string) parse_url(trim((string) $path), PHP_URL_PATH);

        return '/'.trim($path, '/');
    }

    /**
     * Overrides for a path, from a cached map of every row.
     */
    public static function forPath(string $path): ?self
    {
        $all = Cache::rememberForever(self::CACHE_KEY, fn () => self::query()->get()->keyBy('path'));

        return $all->get(self::normalizePath($path));
    }
}
