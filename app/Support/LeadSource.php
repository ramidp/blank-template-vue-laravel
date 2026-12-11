<?php

namespace App\Support;

use Illuminate\Http\Request;

class LeadSource
{
    /**
     * Session key where CaptureLeadSource stores the first touch.
     */
    public const SESSION_KEY = 'lead_source';

    /**
     * Query string keys captured on the first visit.
     */
    public const QUERY_KEYS = [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'gclid',
        'fbclid',
    ];

    /**
     * Lead source columns to merge into any lead row (contact message, subscriber...).
     *
     * @return array<string, string|null>
     */
    public static function fromSession(Request $request): array
    {
        $stored = (array) $request->session()->get(self::SESSION_KEY, []);

        $columns = [...self::QUERY_KEYS, 'referrer', 'landing_path'];

        return collect($columns)
            ->mapWithKeys(fn (string $key): array => [$key => $stored[$key] ?? null])
            ->all();
    }
}
