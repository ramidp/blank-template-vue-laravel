<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    /**
     * Brand colors, business data, extra SEO, custom scripts, captcha and lead delivery
     * (edited by the client in Filament > Settings > Site).
     */
    public function up(): void
    {
        // Brand
        $this->migrator->add('site.footer_text', null);
        $this->migrator->add('site.color_bg', null);
        $this->migrator->add('site.color_surface', null);
        $this->migrator->add('site.color_text', null);
        $this->migrator->add('site.color_muted', null);
        $this->migrator->add('site.color_inverse', null);
        $this->migrator->add('site.color_on_inverse', null);
        $this->migrator->add('site.maintenance_enabled', false);
        $this->migrator->add('site.maintenance_message', 'We are working on something new. Come back soon.');

        // Business
        $this->migrator->add('site.legal_name', null);
        $this->migrator->add('site.tax_id', null);
        $this->migrator->add('site.business_type', 'Organization');
        $this->migrator->add('site.opening_hours', []);
        $this->migrator->add('site.map_embed_url', null);
        $this->migrator->add('site.latitude', null);
        $this->migrator->add('site.longitude', null);

        // SEO
        $this->migrator->add('site.title_separator', '|');
        $this->migrator->add('site.allow_indexing', true);
        $this->migrator->add('site.robots_extra', null);
        $this->migrator->add('site.google_site_verification', null);
        $this->migrator->add('site.bing_site_verification', null);
        $this->migrator->add('site.facebook_domain_verification', null);

        // Contact
        $this->migrator->add('site.whatsapp_number', null);
        $this->migrator->add('site.whatsapp_message', 'Hi! I would like more information.');
        $this->migrator->add('site.whatsapp_button', false);

        // Social
        $this->migrator->add('site.tiktok_url', null);

        // Tracking
        $this->migrator->add('site.head_scripts', null);
        $this->migrator->add('site.body_scripts', null);

        // Forms
        $this->migrator->add('site.captcha_provider', 'none');
        $this->migrator->add('site.captcha_site_key', null);
        $this->migrator->addEncrypted('site.captcha_secret_key', null);
        $this->migrator->add('site.recaptcha_min_score', 0.5);
        $this->migrator->add('site.lead_notification_emails', []);
        $this->migrator->add('site.leads_webhook_url', null);
        $this->migrator->add('site.autoreply_enabled', false);
        $this->migrator->add('site.autoreply_subject', 'We received your message');
        $this->migrator->add('site.autoreply_body', "Hi,\n\nThanks for contacting us. We will get back to you soon.");
    }
};
