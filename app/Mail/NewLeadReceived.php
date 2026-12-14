<?php

namespace App\Mail;

use App\Settings\SiteSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sent to the team (Settings > Site > Forms > notification emails) for every new lead.
 */
class NewLeadReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Model $lead,
        public string $form,
    ) {}

    public function envelope(): Envelope
    {
        $siteName = rescue(fn () => app(SiteSettings::class)->site_name, config('app.name'), false);

        return new Envelope(
            subject: 'New '.$this->form.' lead · '.$siteName,
            replyTo: filled($this->lead->email ?? null) ? [$this->lead->email] : [],
        );
    }

    public function content(): Content
    {
        $fields = collect($this->lead->toArray())
            ->except(['id', 'updated_at', 'notes', 'status'])
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value) => is_scalar($value) ? (string) $value : json_encode($value));

        return new Content(
            markdown: 'mail.new-lead',
            with: [
                'form' => $this->form,
                'fields' => $fields,
                'adminUrl' => url('/admin'),
            ],
        );
    }
}
