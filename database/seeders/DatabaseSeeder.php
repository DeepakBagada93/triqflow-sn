<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::updateOrCreate(
            ['email' => 'admin@triqflow.com'],
            [
                'name' => 'Deepak Bagada',
                'slug' => 'deepak-bagada',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'editorial_role' => 'Founder & Editor-in-Chief',
                'bio' => 'Founder & Editor-in-Chief at TriqFlow and Topclues Solutions.',
                'website_url' => 'https://deepakbagada.in/',
            ]
        );

        User::updateOrCreate(
            ['email' => 'ceo@saasnext.in'],
            [
                'name' => 'Deepak Bagada (SaaS Next)',
                'slug' => 'deepak-bagada-saasnext',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'editorial_role' => 'Founder & AI Architect',
                'bio' => 'Founder of SaaS Next & Topclues Solutions. Building production AI agents and automation systems.',
                'website_url' => 'https://saasnext.in/',
            ]
        );

        $categories = [
            ['name' => 'n8n Workflows', 'type' => 'automation', 'icon' => 'heroicon-o-bolt', 'sort_order' => 1],
            ['name' => 'Make Scenarios', 'type' => 'automation', 'icon' => 'heroicon-o-cog-6-tooth', 'sort_order' => 2],
            ['name' => 'MCP Servers', 'type' => 'skill_directory', 'icon' => 'heroicon-o-server', 'sort_order' => 3],
            ['name' => 'Claude Rules', 'type' => 'skill_directory', 'icon' => 'heroicon-o-document-text', 'sort_order' => 4],
            ['name' => 'AI Agent Packs', 'type' => 'both', 'icon' => 'heroicon-o-cpu-chip', 'sort_order' => 5],
            ['name' => 'Cursor SKILL.md', 'type' => 'skill_directory', 'icon' => 'heroicon-o-code-bracket', 'sort_order' => 6],
            ['name' => 'Multi-Agent Packs', 'type' => 'both', 'icon' => 'heroicon-o-squares-plus', 'sort_order' => 7],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, ['slug' => Str::slug($data['name'])])
            );
        }

        $n8nCategory = Category::where('slug', 'n8n-workflows')->firstOrFail();
        $agentCategory = Category::where('slug', 'ai-agent-packs')->firstOrFail();
        $mcpCategory = Category::where('slug', 'mcp-servers')->firstOrFail();
        $skillCategory = Category::where('slug', 'cursor-skillmd')->firstOrFail();

        $listings = [
            [
                'slug' => 'razorpay-gst-reconciliation-n8n',
                'category_id' => $n8nCategory->id,
                'title' => 'Razorpay & GST Invoice Reconciliation Pipeline (n8n + MySQL)',
                'editorial_kicker' => 'VERIFIED WORKFLOW',
                'tagline' => 'Verify Razorpay HMAC signatures, deduplicate payment.captured webhooks, and log GST-ready rows in MySQL.',
                'description' => "## Architecture\n\n- **Webhook Ingress & HMAC Check:** Validates `X-Razorpay-Signature` using raw request body SHA-256 before any database write.\n- **Idempotency Guard:** Uses `gateway_payment_id` unique key lookup so Razorpay retry deliveries never create duplicate ledger rows.\n- **Settlement & Fee Split:** Separates gross amount, Razorpay fee, and 18% GST component into a reconciliation table.\n\n## Included Artifacts\n\n- `razorpay-reconcile.json` (n8n v1.70+ export)\n- `schema.sql` (MySQL 8.0 ledger + webhook_events tables)\n- Error-trigger Slack alert sub-workflow",
                'setup_guide' => "## Setup\n\n1. Run `schema.sql` against your MySQL 8 database.\n2. Import `razorpay-reconcile.json` into n8n and bind your MySQL + Slack credentials.\n3. Set `RAZORPAY_WEBHOOK_SECRET` in n8n environment variables.\n4. Point a test-mode Razorpay webhook (`payment.captured`) to the production webhook URL and verify a single idempotent row is inserted.",
                'editor_notes' => 'Skip this pack if you process fewer than 30 Razorpay transactions per month or already use an automated ERP bank-feed like Zoho Books.',
                'cost_per_run' => 'INR 0.08 / invoice (self-hosted n8n)',
                'listing_type' => 'paid_product',
                'price' => '1499.00',
                'compare_at_price' => '1999.00',
                'currency' => 'INR',
                'tech_stack' => ['n8n', 'Razorpay', 'MySQL'],
                'compatibility_version' => 'n8n v1.70+ · MySQL 8.0',
                'file_path' => 'listings/razorpay-gst-reconciliation-n8n.zip',
                'file_size_kb' => 94,
                'is_featured' => true,
            ],
            [
                'slug' => 'support-triage-sla-groq-n8n',
                'category_id' => $agentCategory->id,
                'title' => 'Production Support Triage & SLA Escalation Agent (n8n + Groq)',
                'editorial_kicker' => 'BENCHMARKED PACK',
                'tagline' => 'Classify inbound support emails by urgency, extract order IDs, and route SLA breaches under 600ms.',
                'description' => "## What This Pack Solves\n\n- **Deterministic JSON Extraction:** Enforces strict schema output (`category`, `severity`, `order_ref`, `requires_human`) via Groq Llama 3.3 70B.\n- **Fallback Guardrail:** Automatically falls back to keyword rules if the LLM API returns a 429 or malformed payload.\n- **SLA Timer:** Escalates `P1` billing or outage tickets to Slack within 90 seconds.\n\n## Unit Economics\n\nAt ~750 input + 120 output tokens per ticket, Groq inference averages **INR 0.14 per ticket** compared to ~INR 0.65 on GPT-4o-mini at equivalent structured accuracy.",
                'setup_guide' => "## Setup\n\n1. Import `support-triage-agent.json` into n8n.\n2. Add your Groq API key (`GROQ_API_KEY`) and IMAP/Helpdesk webhook trigger.\n3. Configure your Slack `#triage-p1` channel ID in the escalation node.",
                'editor_notes' => 'Do not buy if your support volume is under 50 tickets/week or if compliance requires strictly on-premise air-gapped inference.',
                'cost_per_run' => 'INR 0.14 / ticket',
                'listing_type' => 'paid_product',
                'price' => '1999.00',
                'compare_at_price' => '2499.00',
                'currency' => 'INR',
                'tech_stack' => ['n8n', 'Groq', 'Slack'],
                'compatibility_version' => 'n8n v1.70+ · Groq API',
                'file_path' => 'listings/support-triage-sla-groq-n8n.zip',
                'file_size_kb' => 112,
                'is_featured' => true,
            ],
            [
                'slug' => 'n8n-dlq-slack-alerting-pattern',
                'category_id' => $n8nCategory->id,
                'title' => 'Dead-Letter Queue & Slack Alerting Pattern for n8n',
                'editorial_kicker' => 'DIRECTORY · FREE',
                'tagline' => 'Catch silent webhook failures, store failed payloads for replay, and alert on-call engineers with execution links.',
                'description' => "## Why You Need a DLQ\n\nDefault n8n Error Triggers notify you that a workflow failed, but rarely preserve the exact sanitized payload for one-click replay.\n\n## Pattern Overview\n\n- Captures `execution.id`, `workflow.name`, failing node name, and redacted input JSON.\n- Writes failed events to a `dlq_events` table with `retry_count`.\n- Sends a compact Slack Block Kit alert with a direct link to the failed execution.",
                'setup_guide' => "## Setup\n\n1. Create a global Error Workflow in n8n.\n2. Assign it under **Workflow Settings -> Error Workflow** on every production workflow.\n3. Review the official n8n Error Trigger documentation linked below for payload fields.",
                'editor_notes' => 'Requires self-hosted n8n or n8n Cloud Pro with Error Trigger workflows enabled.',
                'cost_per_run' => '$0.00 / run (self-hosted)',
                'listing_type' => 'free_directory',
                'price' => '0.00',
                'currency' => 'INR',
                'tech_stack' => ['n8n', 'Postgres', 'Slack'],
                'compatibility_version' => 'n8n v1.65+',
                'external_url' => 'https://docs.n8n.io/workflows/executions/',
                'is_featured' => false,
            ],
            [
                'slug' => 'official-mcp-reference-servers',
                'category_id' => $mcpCategory->id,
                'title' => 'Model Context Protocol Reference Servers (TypeScript & Python)',
                'editorial_kicker' => 'MCP DIRECTORY',
                'tagline' => 'Official Anthropic/MCP reference implementations for Postgres, Filesystem, Git, and Fetch over stdio/SSE.',
                'description' => "## Overview\n\nThe canonical reference collection maintained by the Model Context Protocol organization. Ideal baseline before writing custom internal MCP servers.\n\n## Included Servers\n\n- **Postgres (read-only):** Introspects schema and executes read-only `SELECT` queries inside a read-only transaction.\n- **Filesystem:** Sandboxed directory allowlist with path traversal guards.\n- **Fetch:** Converts web pages to clean markdown for agent context.",
                'setup_guide' => "## Setup\n\n1. Clone or run via `npx @modelcontextprotocol/server-filesystem /allowed/path`.\n2. Never pass root `/` or `.env` parent directories to the filesystem allowlist.\n3. For Postgres, always use a dedicated database role with `SELECT`-only grants.",
                'editor_notes' => 'Do not expose stdio reference servers directly on public HTTP endpoints without an authenticated reverse proxy and strict tool-scope limits.',
                'cost_per_run' => '$0.00 (local stdio)',
                'listing_type' => 'free_directory',
                'price' => '0.00',
                'currency' => 'INR',
                'tech_stack' => ['MCP', 'TypeScript', 'Postgres'],
                'compatibility_version' => 'MCP Spec 2025-03+',
                'external_url' => 'https://github.com/modelcontextprotocol/servers',
                'is_featured' => true,
            ],
            [
                'slug' => 'laravel-filament-production-skill',
                'category_id' => $skillCategory->id,
                'title' => 'Laravel 13 + Filament 3 Production Guardrails (SKILL.md)',
                'editorial_kicker' => 'SKILL.MD · FREE',
                'tagline' => 'Repo-scoped agent rules enforcing FormRequests, Pint formatting, Eloquent N+1 checks, and PHPUnit tests.',
                'description' => "## What It Enforces\n\n- **Strict PHP & Laravel Conventions:** Explicit return types, constructor property promotion, and named routes.\n- **Filament Safety:** Resource registration checks, policy guards, and read-only audit columns.\n- **Verification Loop:** Requires `vendor/bin/pint` and `php artisan test --compact` after every edit.",
                'setup_guide' => "## Setup\n\n1. Place the `SKILL.md` file inside `.agents/skills/laravel-best-practices/`.\n2. Keep instructions under 250 lines so coding agents stay within effective instruction-following context.",
                'editor_notes' => 'Opinionated for PHP 8.3+, Laravel 12/13, and Filament 3; skip if maintaining legacy Laravel 9/10 codebases.',
                'cost_per_run' => '$0.00 (local IDE skill)',
                'listing_type' => 'free_directory',
                'price' => '0.00',
                'currency' => 'INR',
                'tech_stack' => ['Cursor', 'Laravel', 'Filament'],
                'compatibility_version' => 'Laravel 13 · Filament 3.3',
                'external_url' => 'https://laravel.com/docs/13.x',
                'is_featured' => false,
            ],
        ];

        foreach ($listings as $item) {
            Listing::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'user_id' => $editor->id,
                    'status' => 'published',
                    'upvotes_count' => 0,
                    'downloads_count' => 0,
                ])
            );
        }

        $this->call(DeskSeeder::class);
    }
}
