<?php

namespace App\Http\Controllers;

use App\Settings\SiteSettings;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    /**
     * /robots.txt with the absolute sitemap URL of the current domain.
     * Outside production, or with "Allow search engines" off in Settings > Site > SEO,
     * every crawler is blocked, so demo links and unfinished sites never get indexed.
     * Extra lines from Settings > Site > SEO are added in production.
     */
    public function __invoke(): Response
    {
        $settings = rescue(fn () => app(SiteSettings::class), null, false);

        $allowIndexing = app()->environment('production') && ($settings?->allow_indexing ?? true);

        $lines = $allowIndexing
            ? [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /account',
                'Disallow: /login',
                'Disallow: /register',
                ...$this->extraLines($settings),
                '',
                'Sitemap: '.route('sitemap'),
            ]
            : [
                'User-agent: *',
                'Disallow: /',
            ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function extraLines(?SiteSettings $settings): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $settings?->robots_extra))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
