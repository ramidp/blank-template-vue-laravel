<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSite;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Filament\Resources\PageSeos\PageSeoResource;
use App\Filament\Resources\Redirects\RedirectResource;
use App\Filament\Resources\Users\UserResource;
use App\Mail\ContactAutoReply;
use App\Mail\NewLeadReceived;
use App\Models\ContactMessage;
use App\Models\PageSeo;
use App\Models\Redirect;
use App\Models\User;
use App\Settings\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class BackofficeTest extends TestCase
{
    use RefreshDatabase;

    private function startedAt(): int
    {
        return (time() - 10) * 1000;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function settings(array $values): void
    {
        $settings = app(SiteSettings::class);
        $settings->fill($values)->save();
    }

    /**
     * @return array<string, mixed>
     */
    private function contactPayload(array $extra = []): array
    {
        return [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'message' => 'I would like a quote for a new website.',
            'website' => '',
            'form_started_at' => $this->startedAt(),
            ...$extra,
        ];
    }

    public function test_every_admin_screen_renders_for_an_admin(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'role' => User::ROLE_ADMIN]);
        $message = ContactMessage::create($this->contactPayload());

        $this->actingAs($admin);

        $this->get(ManageSite::getUrl())->assertOk();
        $this->get(PageSeoResource::getUrl())->assertOk();
        $this->get(RedirectResource::getUrl())->assertOk();
        $this->get(UserResource::getUrl())->assertOk();
        $this->get(ContactMessageResource::getUrl())->assertOk();
        $this->get(ContactMessageResource::getUrl('view', ['record' => $message]))->assertOk();
    }

    public function test_editors_manage_content_but_not_settings(): void
    {
        $editor = User::factory()->create(['is_admin' => true, 'role' => User::ROLE_EDITOR]);

        $this->actingAs($editor);

        $this->get(ContactMessageResource::getUrl())->assertOk();
        $this->get(PageSeoResource::getUrl())->assertOk();
        $this->get(ManageSite::getUrl())->assertForbidden();
        $this->get(UserResource::getUrl())->assertForbidden();
        $this->get(RedirectResource::getUrl())->assertForbidden();
    }

    public function test_redirects_from_the_admin_work_and_count_hits(): void
    {
        $redirect = Redirect::create(['from_path' => 'old-page/', 'to_url' => '/blog', 'status_code' => 301]);

        $this->assertSame('/old-page', $redirect->from_path);

        $this->get('/old-page?utm_source=mail')
            ->assertStatus(301)
            ->assertRedirect(url('/blog').'?utm_source=mail');

        $this->assertSame(1, $redirect->fresh()->hits);

        $redirect->update(['is_active' => false]);

        $this->get('/old-page')->assertNotFound();
    }

    public function test_page_seo_overrides_are_shared_with_the_page(): void
    {
        PageSeo::create(['path' => '/', 'title' => 'Custom home title', 'noindex' => true]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('page_seo.title', 'Custom home title')
            ->where('page_seo.noindex', true));

        $this->get('/sitemap.xml')->assertDontSee('<loc>'.url('/').'</loc>', false);
    }

    public function test_coming_soon_page_hides_the_site_from_visitors_only(): void
    {
        $this->settings(['maintenance_enabled' => true]);

        $this->get('/')
            ->assertStatus(503)
            ->assertInertia(fn (Assert $page) => $page->component('ComingSoon'));

        $this->get('/robots.txt')->assertOk();

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Home'));
    }

    public function test_captcha_blocks_forms_without_a_valid_token(): void
    {
        $this->settings([
            'captcha_provider' => 'turnstile',
            'captcha_site_key' => 'site-key',
            'captcha_secret_key' => 'secret-key',
        ]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('captcha.provider', 'turnstile')
            ->where('captcha.site_key', 'site-key')
            ->missing('captcha.secret_key'));

        Http::fake([
            'challenges.cloudflare.com/*' => Http::sequence()
                ->push(['success' => false])
                ->push(['success' => true]),
        ]);

        $this->post('/contact', $this->contactPayload(['captcha_token' => 'bad']))
            ->assertSessionHasErrors('captcha_token');

        $this->assertDatabaseCount('contact_messages', 0);

        $this->post('/contact', $this->contactPayload(['captcha_token' => 'good']))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_new_leads_notify_the_team_call_the_webhook_and_auto_reply(): void
    {
        Mail::fake();
        Http::fake(['hooks.example.com/*' => Http::response(['ok' => true])]);

        $this->settings([
            'lead_notification_emails' => ['team@example.com'],
            'leads_webhook_url' => 'https://hooks.example.com/lead',
            'autoreply_enabled' => true,
        ]);

        $this->post('/contact', $this->contactPayload())->assertSessionHas('contact_success');

        Mail::assertSent(NewLeadReceived::class, fn (NewLeadReceived $mail) => $mail->hasTo('team@example.com'));
        Mail::assertSent(ContactAutoReply::class, fn (ContactAutoReply $mail) => $mail->hasTo('jane@example.com'));
        Http::assertSent(fn ($request) => $request->url() === 'https://hooks.example.com/lead'
            && $request['form'] === 'contact'
            && $request['data']['email'] === 'jane@example.com');

        $this->assertSame('new', ContactMessage::first()->status);
    }

    public function test_leads_export_as_csv(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        ContactMessage::create($this->contactPayload());

        Livewire::test(ListContactMessages::class)
            ->callAction('exportCsv')
            ->assertFileDownloaded('messages-'.now()->format('Y-m-d').'.csv');
    }

    public function test_robots_txt_respects_the_indexing_switch_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->settings(['allow_indexing' => true, 'robots_extra' => 'Disallow: /private']);

        $this->get('/robots.txt')->assertSee('Disallow: /private')->assertSee('Sitemap:');

        $this->settings(['allow_indexing' => false]);

        $this->get('/robots.txt')->assertSee('Disallow: /')->assertDontSee('Sitemap:');
    }

    public function test_brand_colors_and_verification_codes_reach_the_html(): void
    {
        $this->settings([
            'color_inverse' => '#123456',
            'color_text' => 'red; } body { display:none',
            'google_site_verification' => 'abc123',
        ]);

        $this->get('/')
            ->assertSee('--color-inverse: #123456', false)
            ->assertDontSee('display:none', false)
            ->assertSee('<meta name="google-site-verification" content="abc123">', false);
    }

    public function test_error_pages_get_the_site_props_for_the_header_and_footer(): void
    {
        $this->app['env'] = 'staging';

        $this->settings(['site_name' => 'Acme Studio', 'contact_email' => 'hello@acme.test']);

        $this->get('/does-not-exist')
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Error')
                ->where('status', 404)
                ->where('site.name', 'Acme Studio')
                ->where('site.contact.email', 'hello@acme.test')
                ->has('auth')
                ->has('url'));
    }
}
