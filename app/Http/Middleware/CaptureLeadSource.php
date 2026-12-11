<?php

namespace App\Http\Middleware;

use App\Support\LeadSource;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CaptureLeadSource
{
    /**
     * Store the campaign that brought the visitor (first touch wins):
     * UTM parameters, ad click IDs, external referrer and landing path.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->is('admin*', 'livewire*', 'build/*', 'uploads/*') && $request->hasSession()) {
            $stored = (array) $request->session()->get(LeadSource::SESSION_KEY, []);

            if ($stored === []) {
                $data = [];

                foreach (LeadSource::QUERY_KEYS as $key) {
                    $value = $request->query($key);

                    if (is_string($value) && $value !== '') {
                        $data[$key] = Str::limit($value, 250, '');
                    }
                }

                $referrer = (string) $request->headers->get('referer', '');
                $referrerHost = parse_url($referrer, PHP_URL_HOST);

                // Only external referrers are useful (not our own pages)
                if ($referrer !== '' && $referrerHost && $referrerHost !== $request->getHost()) {
                    $data['referrer'] = Str::limit($referrer, 2000, '');
                }

                $data['landing_path'] = Str::limit($request->getRequestUri(), 2000, '');

                $request->session()->put(LeadSource::SESSION_KEY, $data);
            }
        }

        return $next($request);
    }
}
