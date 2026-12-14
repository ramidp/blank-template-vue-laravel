<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Redirect managed in Filament > SEO > Redirects.
 */
class Redirect extends Model
{
    public const CACHE_KEY = 'redirects';

    public const STATUS_CODES = [
        301 => '301 Permanent',
        302 => '302 Temporary',
    ];

    protected $fillable = [
        'from_path',
        'to_url',
        'status_code',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'status_code' => 'integer',
            'last_hit_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Redirect $redirect): void {
            $redirect->from_path = PageSeo::normalizePath($redirect->from_path);
        });

        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Active redirect for a path, from a cached map (no query per request).
     *
     * @return array{id: int, to_url: string, status_code: int}|null
     */
    public static function findForPath(string $path): ?array
    {
        $map = Cache::rememberForever(self::CACHE_KEY, fn (): array => self::query()
            ->where('is_active', true)
            ->get(['id', 'from_path', 'to_url', 'status_code'])
            ->mapWithKeys(fn (Redirect $redirect): array => [$redirect->from_path => [
                'id' => $redirect->id,
                'to_url' => $redirect->to_url,
                'status_code' => $redirect->status_code,
            ]])
            ->all());

        return $map[PageSeo::normalizePath($path)] ?? null;
    }
}
