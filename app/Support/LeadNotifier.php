<?php

namespace App\Support;

use App\Mail\ContactAutoReply;
use App\Mail\NewLeadReceived;
use App\Settings\SiteSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

/**
 * Delivers a new lead after it is saved: email to the team, webhook (Zapier, Make, a CRM)
 * and, for contact messages, an optional auto-reply to the visitor.
 * Every step is wrapped in rescue(): a mail or webhook failure never breaks the form.
 */
class LeadNotifier
{
    /**
     * @param  string  $form  Form name sent in the email subject and webhook payload (contact, newsletter...)
     */
    public static function send(Model $lead, string $form): void
    {
        $settings = rescue(fn () => app(SiteSettings::class), null, false);

        $recipients = collect($settings?->lead_notification_emails ?? [])
            ->push(config('mail.admin_address'))
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();

        if ($recipients !== []) {
            rescue(fn () => Mail::to($recipients)->send(new NewLeadReceived($lead, $form)));
        }

        if (filled($settings?->leads_webhook_url)) {
            rescue(fn () => Http::timeout(5)->post($settings->leads_webhook_url, [
                'form' => $form,
                'site' => $settings->site_name,
                'created_at' => $lead->created_at?->toIso8601String(),
                'data' => collect($lead->toArray())->except(['id', 'updated_at', 'notes'])->all(),
            ]));
        }

        if ($form === 'contact' && $settings?->autoreply_enabled && filled($lead->email ?? null)) {
            rescue(fn () => Mail::to($lead->email)->send(new ContactAutoReply(
                subjectLine: (string) ($settings->autoreply_subject ?: 'We received your message'),
                body: (string) $settings->autoreply_body,
                siteName: $settings->site_name,
            )));
        }
    }
}
