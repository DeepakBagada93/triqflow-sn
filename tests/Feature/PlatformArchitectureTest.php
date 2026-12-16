<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\OrderSubmittedMail;
use App\Models\Category;
use App\Models\Listing;
use App\Models\OrderItem;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PlatformArchitectureTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_top_level_pillar_and_utility_routes_return_200(): void
    {
        $routes = [
            '/',
            '/ai-news',
            '/ai-agents',
            '/automation',
            '/developer-tools',
            '/tutorials',
            '/research',
            '/about',
            '/contact',
            '/authors',
            '/newsletter',
            '/resources',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_legacy_v1_routes_return_301_redirects_to_canonical_destinations(): void
    {
        $this->get('/news')->assertRedirect('/ai-news')->assertStatus(301);
        $this->get('/workflows')->assertRedirect('/automation')->assertStatus(301);
        $this->get('/mcp-directory')->assertRedirect('/developer-tools')->assertStatus(301);
        $this->get('/subscribe')->assertRedirect('/newsletter')->assertStatus(301);

        $author = User::factory()->create(['role' => 'admin']);
        $post = Post::factory()->create([
            'user_id' => $author->id,
            'pillar' => 'ai-agents',
            'section' => 'ai-agents',
            'slug' => 'what-is-harness-engineering',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->get('/news/'.$post->slug)
            ->assertStatus(301)
            ->assertRedirect($post->url());
    }

    public function test_section_scoped_article_renders_canonical_url_dates_and_sources(): void
    {
        $author = User::factory()->create([
            'name' => 'Deepak Bagada',
            'slug' => 'deepak-bagada',
            'role' => 'admin',
            'editorial_role' => 'Founder & Editor-in-Chief',
        ]);

        $post = Post::factory()->create([
            'user_id' => $author->id,
            'title' => 'Production n8n AI Automation Workflows',
            'slug' => 'n8n-ai-automation-workflows',
            'pillar' => 'automation',
            'section' => 'automation',
            'kind' => 'checklist',
            'sources' => [
                ['label' => 'n8n Docs', 'url' => 'https://docs.n8n.io/', 'type' => 'docs'],
            ],
            'attachments' => [
                ['label' => 'Lead Sync Blueprint', 'format' => 'n8n JSON', 'url' => 'https://n8n.io/workflows/'],
            ],
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get('/automation/n8n-ai-automation-workflows')
            ->assertOk()
            ->assertSee('Production n8n AI Automation Workflows')
            ->assertSee('<link rel="canonical" href="'.$post->url().'">', false)
            ->assertSee('Published ')
            ->assertSee('Updated ')
            ->assertSee('n8n Docs')
            ->assertSee('Lead Sync Blueprint')
            ->assertSee(route('authors.show', $author), false);

        // Accessing under wrong section redirects 301 to canonical section URL
        $this->get('/ai-news/n8n-ai-automation-workflows')
            ->assertStatus(301)
            ->assertRedirect($post->url());
    }

    public function test_author_directory_and_profile_page_render_person_schema(): void
    {
        $author = User::factory()->create([
            'name' => 'Deepak Bagada',
            'slug' => 'deepak-bagada',
            'role' => 'admin',
            'editorial_role' => 'Founder & Editor-in-Chief',
            'bio' => 'AI systems architect.',
            'github_url' => 'https://github.com/deepakbagada',
        ]);

        Post::factory()->create([
            'user_id' => $author->id,
            'title' => 'Harness Engineering Guide',
            'slug' => 'harness-engineering-guide',
            'pillar' => 'ai-agents',
            'section' => 'ai-agents',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->get('/authors')
            ->assertOk()
            ->assertSee('Deepak Bagada');

        $this->get('/authors/deepak-bagada')
            ->assertOk()
            ->assertSee('Deepak Bagada')
            ->assertSee('Founder &amp; Editor-in-Chief', false)
            ->assertSee('Harness Engineering Guide')
            ->assertSee('"@type":"Person"', false);
    }

    public function test_sitemap_and_llms_include_new_sections_authors_and_article_urls(): void
    {
        $author = User::factory()->create([
            'name' => 'TriqFlow Editor',
            'slug' => 'triqflow-editor',
            'role' => 'admin',
        ]);

        $post = Post::factory()->create([
            'user_id' => $author->id,
            'title' => 'Best MCP Servers',
            'slug' => 'best-mcp-servers',
            'pillar' => 'developer-tools',
            'section' => 'developer-tools',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('sections.show', 'ai-news'), false)
            ->assertSee(route('sections.show', 'automation'), false)
            ->assertSee(route('sections.show', 'developer-tools'), false)
            ->assertSee(route('sections.show', 'tutorials'), false)
            ->assertSee(route('sections.show', 'research'), false)
            ->assertSee(route('pages.resources'), false)
            ->assertSee(route('authors.show', $author), false)
            ->assertSee($post->url(), false)
            ->assertDontSee('?category=', false)
            ->assertDontSee(route('pages.contact'), false);

        $this->get('/market?category=ai-agent-packs')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);

        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('TriqFlow — Discover. Build. Automate.')
            ->assertSee($post->url(), false);
    }

    public function test_anyone_can_submit_ai_agent_or_workflow_into_pending_review_queue(): void
    {
        $category = Category::create([
            'name' => 'AI Agent Packs',
            'slug' => 'ai-agent-packs',
            'type' => 'both',
            'is_active' => true,
        ]);

        $this->get('/submit')->assertOk()->assertSee('Submit an AI Agent, Workflow, or MCP Server');

        $this->post('/submit', [
            'submitter_name' => 'Community Builder',
            'submitter_email' => 'builder@example.com',
            'title' => 'LangGraph Support Triage Agent',
            'category_id' => $category->id,
            'listing_type' => 'free_directory',
            'currency' => 'USD',
            'tagline' => 'Triages inbound support tickets and routes edge cases to Slack.',
            'description' => 'Full production LangGraph support agent with deterministic JSON schema outputs and retry handling.',
            'setup_guide' => 'Set OPENAI_API_KEY and SLACK_WEBHOOK_URL, then run python main.py.',
            'tech_stack' => 'LangGraph, Python, Slack',
        ])->assertRedirect('/submit');

        $this->assertDatabaseHas('users', [
            'email' => 'builder@example.com',
            'role' => 'creator',
        ]);

        $this->assertDatabaseHas('listings', [
            'title' => 'LangGraph Support Triage Agent',
            'status' => 'pending_review',
        ]);

        // Pending submissions must NOT leak into sitemap.xml before admin approval
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee('langgraph-support-triage-agent');
    }

    public function test_ceo_saasnext_admin_account_can_access_admin_panel(): void
    {
        $ceoAdmin = User::factory()->create([
            'name' => 'Deepak Bagada (SaaS Next)',
            'email' => 'ceo@saasnext.in',
            'role' => 'admin',
        ]);

        $this->actingAs($ceoAdmin)
            ->get('/admin/listings')
            ->assertOk();
    }

    public function test_free_skill_zip_subscribes_newsletter_emails_attachment_and_downloads_from_website(): void
    {
        Mail::fake();
        Storage::fake('private');
        Storage::disk('private')->put('products/free-skill.zip', 'fake-zip-bytes');

        $creator = User::factory()->create(['role' => 'admin']);
        $category = Category::create([
            'name' => 'n8n Workflows',
            'slug' => 'n8n-workflows',
            'type' => 'automation',
            'is_active' => true,
        ]);

        $listing = Listing::create([
            'user_id' => $creator->id,
            'category_id' => $category->id,
            'title' => 'Free n8n DLQ Skill',
            'slug' => 'free-n8n-dlq-skill',
            'tagline' => 'Free webhook idempotency & DLQ pack.',
            'description' => 'Detailed free pack.',
            'setup_guide' => 'Unzip and run smoke test.',
            'listing_type' => 'free_directory',
            'price' => 0,
            'currency' => 'INR',
            'file_path' => 'products/free-skill.zip',
            'file_size_kb' => 1,
            'status' => 'published',
        ]);

        $response = $this->post(route('checkout.store', $listing), [
            'name' => 'Free Buyer',
            'email' => 'freebuyer@example.com',
            'payment_method' => 'free_request',
            'subscribe_newsletter' => '1',
        ]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'freebuyer@example.com',
            'status' => 'confirmed',
            'source' => 'free_skill',
        ]);

        Mail::assertSent(OrderSubmittedMail::class, function ($mail): bool {
            return $mail->hasTo('freebuyer@example.com')
                && count($mail->attachments()) === 1;
        });

        $confirmationUrl = $response->headers->get('Location');
        $this->assertNotNull($confirmationUrl);

        $confirmPage = $this->get($confirmationUrl);
        $confirmPage->assertOk()->assertSee('Download ZIP');

        $orderItem = OrderItem::firstOrFail();
        $signedDownload = URL::temporarySignedRoute(
            'download.free',
            now()->addMinutes(15),
            ['orderItem' => $orderItem->id]
        );

        $this->get($signedDownload)
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="free-skill.zip"');
    }
}
