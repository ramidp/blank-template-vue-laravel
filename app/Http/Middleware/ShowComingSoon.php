<?php

namespace App\Http\Middleware;

use App\Settings\SiteSettings;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ShowComingSoon
{
    /**
     * "Coming soon" page for visitors while maintenance is on (Filament > Settings > Site > Brand).
     * Panel users, the admin, login, sitemap and robots keep working.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $enabled = rescue(fn () => app(SiteSettings::class)->maintenance_enabled, false, false);

        if (! $enabled || $request->user()?->is_admin) {
            return $next($request);
        }

        if ($request->is('admin*', 'livewire*', 'login', 'logout', 'robots.txt', 'sitemap.xml', 'up')) {
            return $next($request);
        }

        return Inertia::render('ComingSoon')
            ->toResponse($request)
            ->setStatusCode(503)
            ->header('Retry-After', '3600');
    }
}
