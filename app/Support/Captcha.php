<?php

namespace App\Support;

use App\Settings\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

/**
 * Optional captcha for public forms: Cloudflare Turnstile or Google reCAPTCHA v3.
 * Provider and keys come from Filament > Settings > Site > Forms.
 * With provider "none" (default) or missing keys, every request passes:
 * the honeypot and time trap in SpamGuard still apply.
 */
class Captcha
{
    public const PROVIDERS = [
        'none' => 'None (honeypot only)',
        'turnstile' => 'Cloudflare Turnstile (recommended)',
        'recaptcha' => 'Google reCAPTCHA v3',
    ];

    /**
     * Name of the field the front sends with the token.
     */
    public const FIELD = 'captcha_token';

    /**
     * Values the front needs to render the widget (never the secret key).
     *
     * @return array{provider: string, site_key: string|null}
     */
    public static function frontConfig(): array
    {
        $settings = self::settings();

        if (! $settings || ! self::isEnabled($settings)) {
            return ['provider' => 'none', 'site_key' => null];
        }

        return ['provider' => $settings->captcha_provider, 'site_key' => $settings->captcha_site_key];
    }

    /**
     * True when the request carries a valid token (or the captcha is off).
     */
    public static function passes(Request $request): bool
    {
        $settings = self::settings();

        if (! $settings || ! self::isEnabled($settings)) {
            return true;
        }

        $token = (string) $request->input(self::FIELD, '');

        if ($token === '') {
            return false;
        }

        $endpoint = $settings->captcha_provider === 'turnstile'
            ? 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
            : 'https://www.google.com/recaptcha/api/siteverify';

        $result = rescue(fn () => Http::asForm()->timeout(5)->post($endpoint, [
            'secret' => $settings->captcha_secret_key,
            'response' => $token,
            'remoteip' => $request->ip(),
        ])->json(), null);

        // If the provider cannot be reached, let the request through (SpamGuard still applies)
        if (! is_array($result)) {
            report(new \RuntimeException('Captcha provider could not be reached.'));

            return true;
        }

        if (! ($result['success'] ?? false)) {
            return false;
        }

        if ($settings->captcha_provider === 'recaptcha') {
            return (float) ($result['score'] ?? 0) >= $settings->recaptcha_min_score;
        }

        return true;
    }

    /**
     * Stop the request with a form error when the captcha fails.
     *
     * @throws ValidationException
     */
    public static function validate(Request $request): void
    {
        if (! self::passes($request)) {
            throw ValidationException::withMessages([
                self::FIELD => 'Please confirm you are not a robot and try again.',
            ]);
        }
    }

    private static function isEnabled(SiteSettings $settings): bool
    {
        return in_array($settings->captcha_provider, ['turnstile', 'recaptcha'], true)
            && filled($settings->captcha_site_key)
            && filled($settings->captcha_secret_key);
    }

    private static function settings(): ?SiteSettings
    {
        return rescue(fn () => app(SiteSettings::class), null, false);
    }
}
