<?php

namespace App\Support;

use Illuminate\Http\Request;

class SpamGuard
{
    /**
     * Minimum seconds a human needs to fill a form.
     */
    private const MIN_SECONDS = 3;

    /**
     * True when the request looks automated: the hidden honeypot field
     * was filled, or the form was sent faster than a person could.
     */
    public static function isSpam(Request $request): bool
    {
        if (filled($request->input('website'))) {
            return true;
        }

        $startedAt = (int) $request->input('form_started_at', 0);

        return $startedAt === 0 || (time() * 1000 - $startedAt) < self::MIN_SECONDS * 1000;
    }
}
