<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    /**
     * Default values for Site settings (edited by the client in Filament > Settings > Site).
     */
    public function up(): void
    {
        // Brand
        $this->migrator->add('site.site_name', 'Landing Template');
        $this->migrator->add('site.tagline', 'A clear one-line promise about what you do.');
        $this->migrator->add('site.logo', null);
        $this->migrator->add('site.favicon', null);
        $this->migrator->add('site.hero_image', null);

        // SEO
        $this->migrator->add('site.default_meta_description', 'Short description of the business, shown in search results and when the page is shared.');
        $this->migrator->add('site.default_og_image', null);

        // Contact
        $this->migrator->add('site.contact_email', 'hello@example.com');
        $this->migrator->add('site.contact_phone', '+1 000 000 0000');
        $this->migrator->add('site.address', '123 Main Street, City, Country');

        // Social
        $this->migrator->add('site.instagram_url', null);
        $this->migrator->add('site.facebook_url', null);
        $this->migrator->add('site.linkedin_url', null);
        $this->migrator->add('site.x_url', null);
        $this->migrator->add('site.youtube_url', null);

        // Tracking
        $this->migrator->add('site.gtm_id', null);
    }
};
