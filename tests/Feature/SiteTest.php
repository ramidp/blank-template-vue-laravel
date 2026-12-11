<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscriber;
use App\Models\User;
use App\Support\ImageVariants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Timestamp that passes the spam guard's minimum fill time.
     */
    private function startedAt(): int
    {
        return (time() - 10) * 1000;
    }

    public function test_home_page_renders_with_its_sections(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->has('services', 4)
                ->has('testimonials', 3)
                ->has('faqs', 4)
                ->has('team', 4)
                ->has('latestPosts', 3)
                ->has('site.name'));
    }

    public function test_contact_form_saves_a_valid_message_with_lead_source(): void
    {
        $this->get('/?utm_source=google&utm_campaign=launch');

        $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'JANE@example.com',
            'message' => 'I would like a quote for a new website.',
            'website' => '',
            'form_started_at' => $this->startedAt(),
        ])->assertRedirect()->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'jane@example.com',
            'utm_source' => 'google',
            'utm_campaign' => 'launch',
        ]);
    }

    public function test_contact_form_rejects_invalid_data(): void
    {
        $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
            'website' => '',
            'form_started_at' => $this->startedAt(),
        ])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_honeypot_submission_is_not_saved(): void
    {
        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Buy cheap things now please.',
            'website' => 'https://spam.example',
            'form_started_at' => $this->startedAt(),
        ])->assertSessionHas('contact_success');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_newsletter_saves_once_and_rejects_duplicates(): void
    {
        $payload = [
            'newsletter_email' => 'Reader@Example.com',
            'website' => '',
            'form_started_at' => $this->startedAt(),
        ];

        $this->post('/newsletter', $payload)->assertSessionHas('newsletter_success');
        $this->assertDatabaseHas('subscribers', ['email' => 'reader@example.com']);

        $this->post('/newsletter', $payload)->assertSessionHasErrors('newsletter_email');
        $this->assertSame(1, Subscriber::count());
    }

    public function test_blog_shows_published_posts_and_hides_drafts(): void
    {
        $published = Post::create([
            'title' => 'Published post',
            'slug' => 'published-post',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        Post::create([
            'title' => 'Draft post',
            'slug' => 'draft-post',
            'is_published' => false,
        ]);

        $this->get('/blog')->assertOk();
        $this->get('/blog/'.$published->slug)->assertOk();
        $this->get('/blog/draft-post')->assertNotFound();
    }

    public function test_register_login_and_account(): void
    {
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'website' => '',
            'form_started_at' => $this->startedAt(),
        ])->assertRedirect('/account');

        $this->assertAuthenticated();
        $this->assertFalse(User::firstWhere('email', 'new@example.com')->is_admin);

        $this->get('/account')->assertOk();
    }

    public function test_guests_are_redirected_from_the_account_page(): void
    {
        $this->get('/account')->assertRedirect('/login');
    }

    public function test_non_admin_users_cannot_enter_the_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_users_can_enter_the_admin_panel(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_sitemap_lists_public_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('blog.index'), false);
    }

    public function test_robots_txt_blocks_crawlers_outside_production(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /', false);
    }

    public function test_canonical_url_keeps_the_page_number_only(): void
    {
        $this->get('/blog?page=2&utm_source=google')
            ->assertInertia(fn (Assert $page) => $page->where('url', url('/blog').'?page=2'));

        $this->get('/blog?utm_source=google')
            ->assertInertia(fn (Assert $page) => $page->where('url', url('/blog')));
    }

    public function test_image_payload_without_variants_uses_absolute_original_url(): void
    {
        $payload = ImageVariants::payload('images/missing.jpg', 'Alt text');

        $this->assertSame(asset('images/missing.jpg'), $payload['src']);
        $this->assertNull($payload['srcset']);
        $this->assertStringStartsWith('http', $payload['og']);
        $this->assertSame('Alt text', $payload['alt']);
    }
}
