<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\NewsletterConfirmMail;
use App\Mail\OrderSubmittedMail;
use App\Models\Category;
use App\Models\Listing;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Post;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MarketplaceFlowsTest extends TestCase
{
    use RefreshDatabase;

    private function createPublishedListing(array $overrides = []): Listing
    {
        $creator = User::factory()->create(['role' => 'creator']);
        $category = Category::create([
            'name' => 'Workflows',
            'slug' => 'workflows-'.uniqid(),
            'is_active' => true,
        ]);

        return Listing::create(array_merge([
            'user_id' => $creator->id,
            'category_id' => $category->id,
            'title' => 'Cold Outreach Autopilot',
            'slug' => 'cold-outreach-autopilot-'.uniqid(),
            'tagline' => 'Verified n8n + Apollo outreach sequence',
            'description' => 'Full production workflow.',
            'listing_type' => 'paid_product',
            'price' => 1499.00,
            'currency' => 'INR',
            'tech_stack' => ['n8n', 'Apollo', 'Groq'],
            'cost_per_run' => 'INR 0.40 / lead',
            'editor_notes' => 'Skip if you send fewer than 200 emails per month.',
            'status' => 'published',
        ], $overrides));
    }

    public function test_buyer_can_register_login_and_view_orders(): void
    {
        $registerResponse = $this->post('/register', [
            'name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertRedirect('/orders');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'buyer@example.com',
            'role' => 'buyer',
        ]);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'buyer@example.com',
            'password' => 'password123',
        ])->assertRedirect('/orders');

        $this->get('/orders')->assertOk();
    }

    public function test_guest_checkout_creates_order_sends_mail_and_opens_signed_confirmation(): void
    {
        Mail::fake();

        $listing = $this->createPublishedListing();

        $response = $this->post(route('checkout.store', $listing), [
            'name' => 'Guest Buyer',
            'email' => 'guest@example.com',
            'payment_method' => 'manual_upi',
            'notes' => 'Need GST invoice',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame('guest@example.com', $order->buyer_email);
        $this->assertSame('pending', $order->status);

        Mail::assertSent(OrderSubmittedMail::class, fn (OrderSubmittedMail $mail) => $mail->hasTo('guest@example.com'));

        $redirectUrl = $response->headers->get('Location');
        $this->assertNotNull($redirectUrl);

        $this->get($redirectUrl)->assertOk()->assertSee($order->order_number);

        $this->post('/logout');

        $unsignedUrl = route('orders.confirmation', $order);
        $this->get($unsignedUrl)->assertForbidden();
    }

    public function test_free_listing_form_capture_unlocks_instant_access(): void
    {
        Mail::fake();

        $listing = $this->createPublishedListing([
            'listing_type' => 'free_directory',
            'price' => 0.00,
            'external_url' => 'https://example.com/free-pack',
        ]);

        $response = $this->post(route('checkout.store', $listing), [
            'name' => 'Free Reader',
            'email' => 'free@example.com',
            'payment_method' => 'free_request',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->paid_at);

        $redirectUrl = $response->headers->get('Location');
        $this->get((string) $redirectUrl)
            ->assertOk()
            ->assertSee('Payment confirmed')
            ->assertSee('https://example.com/free-pack');
    }

    public function test_og_image_endpoints_return_valid_png_cards(): void
    {
        $listing = $this->createPublishedListing();
        $author = User::factory()->create(['role' => 'admin']);
        $post = Post::factory()->create([
            'user_id' => $author->id,
            'listing_id' => $listing->id,
            'published_at' => now()->subHour(),
        ]);

        $listingOg = $this->get(route('og.listing', $listing));
        $listingOg->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertStringStartsWith("\x89PNG", (string) $listingOg->getContent());

        $postOg = $this->get(route('og.post', $post));
        $postOg->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertStringStartsWith("\x89PNG", (string) $postOg->getContent());
    }

    public function test_sponsor_intake_creates_requested_sponsor(): void
    {
        $this->get('/sponsor')->assertOk();

        $response = $this->post('/sponsor', [
            'company_name' => 'Acme AI',
            'contact_name' => 'Jane Doe',
            'contact_email' => 'jane@acme.test',
            'product_url' => 'https://acme.test',
            'tier' => 'teardown',
            'pitch' => 'We built a deterministic webhook router.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas(Sponsor::class, [
            'company_name' => 'Acme AI',
            'tier' => 'teardown',
            'status' => 'requested',
        ]);
    }

    public function test_newsletter_double_opt_in_and_unsubscribe_flow(): void
    {
        Mail::fake();

        $this->post('/newsletter', [
            'email' => 'reader@example.com',
            'source' => 'homepage',
        ])->assertRedirect();

        $subscriber = NewsletterSubscriber::where('email', 'reader@example.com')->firstOrFail();
        $this->assertSame('pending', $subscriber->status);
        $this->assertNotNull($subscriber->confirm_token);
        $this->assertNotNull($subscriber->unsubscribe_token);

        Mail::assertSent(NewsletterConfirmMail::class, fn (NewsletterConfirmMail $mail) => $mail->hasTo('reader@example.com'));

        $this->get(route('newsletter.confirm', $subscriber->confirm_token))
            ->assertOk()
            ->assertSee('Subscription confirmed.');

        $subscriber->refresh();
        $this->assertSame('confirmed', $subscriber->status);
        $this->assertNull($subscriber->confirm_token);

        $this->get(route('newsletter.unsubscribe', $subscriber->unsubscribe_token))
            ->assertOk()
            ->assertSee('Unsubscribed.');

        $this->assertSame('unsubscribed', $subscriber->fresh()->status);
    }

    public function test_listing_show_renders_dispatch_rail_editor_notes_cost_and_curation_signals(): void
    {
        $author = User::factory()->create(['name' => 'Deepak Bagada', 'role' => 'admin']);
        $listing = $this->createPublishedListing([
            'user_id' => $author->id,
            'slug' => 'cold-outreach-autopilot-n8n',
        ]);

        $post = Post::factory()->create([
            'user_id' => $author->id,
            'listing_id' => $listing->id,
            'title' => 'Cold outreach scoring teardown',
            'published_at' => now()->subHour(),
        ]);

        $response = $this->get(route('listings.show', $listing));

        $response->assertOk()
            ->assertSee($post->title)
            ->assertSee('INR 0.40 / lead')
            ->assertSee('Skip if you send fewer than 200 emails per month.');
    }

    public function test_public_pages_feed_llms_and_search_highlighting_work(): void
    {
        $listing = $this->createPublishedListing(['title' => 'Apollo Lead Scorer']);
        $author = User::factory()->create(['role' => 'admin']);
        Post::factory()->create([
            'user_id' => $author->id,
            'title' => 'Apollo Benchmark Dispatch',
            'published_at' => now()->subHour(),
        ]);

        $this->get('/sell')->assertOk();
        $this->get('/saved')->assertOk();

        $feed = $this->get('/feed.xml');
        $feed->assertOk()
            ->assertSee('Apollo Lead Scorer', false)
            ->assertSee('Apollo Benchmark Dispatch', false);

        $llms = $this->get('/llms.txt');
        $llms->assertOk();
        $this->assertTrue($llms->headers->has('Last-Modified'));

        $search = $this->get('/search?q=Apollo');
        $search->assertOk()->assertSee('<mark', false);
    }

    public function test_seo_hubs_navigation_and_sitemap_work(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Discover. Build. Automate.')
            ->assertSee('AI News')
            ->assertSee('AI Agents')
            ->assertSee('Automation')
            ->assertSee('Developer Tools')
            ->assertSee('Tutorials')
            ->assertSee('Research')
            ->assertSee('About');

        $this->get('/ai-agents')->assertOk()->assertSee('AI Agents');
        $this->get('/skills-rules')->assertOk()->assertSee('Skills & Rules');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('sections.show', 'ai-agents'), false)
            ->assertSee(route('market.skills'), false);
    }
}
