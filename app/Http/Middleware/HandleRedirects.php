<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    /**
     * Redirects from Filament > SEO > Redirects. Runs before routing, on GET and HEAD only.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        if ($request->is('admin*', 'livewire*', 'build/*', 'uploads/*', 'css/*', 'images/*')) {
            return $next($request);
        }

        // rescue(): the site keeps working before the redirects table is migrated
        $redirect = rescue(fn () => Redirect::findForPath($request->path()), null, false);

        if (! $redirect) {
            return $next($request);
        }

        rescue(fn () => DB::table('redirects')->where('id', $redirect['id'])->update([
            'hits' => DB::raw('hits + 1'),
            'last_hit_at' => now(),
        ]), null, false);

        $target = str_starts_with($redirect['to_url'], 'http') ? $redirect['to_url'] : url($redirect['to_url']);

        // Keep campaign parameters (utm_*, gclid...) on the way to the new page
        if ($request->getQueryString() && ! str_contains($target, '?')) {
            $target .= '?'.$request->getQueryString();
        }

        return redirect()->away($target, $redirect['status_code']);
    }
}
