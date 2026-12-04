<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('email', 'admin@triqflow.com')->first()
            ?? User::where('role', 'admin')->firstOrFail();

        if (blank($author->slug)) {
            $author->update([
                'slug' => Str::slug($author->name) ?: 'triqflow-desk',
                'editorial_role' => $author->editorial_role ?: 'Founder & Editor-in-Chief',
                'bio' => $author->bio ?: 'AI systems architect and automation engineer leading the TriqFlow editorial & engineering desk.',
            ]);
        }

        $listings = Listing::query()->pluck('id', 'slug');

        $posts = [
            [
                'slug' => 'reconciling-razorpay-webhooks-without-double-counting',
                'listing_slug' => 'razorpay-gst-reconciliation-n8n',
                'kicker' => 'TEARDOWN',
                'kind' => 'teardown',
                'pillar' => 'automation',
                'section' => 'automation',
                'title' => 'Reconciling Razorpay Webhooks Against MySQL Without Double-Counting',
                'deck' => 'Verify X-Razorpay-Signature on the raw body, enforce a unique payment_id constraint, and split 18% GST cleanly in n8n.',
                'read_minutes' => 6,
                'is_featured' => true,
                'published_at' => now()->subDays(4),
                'tags' => ['razorpay', 'n8n', 'webhooks', 'mysql'],
                'sources' => [
                    ['label' => 'Razorpay Webhooks Validation Docs', 'url' => 'https://razorpay.com/docs/webhooks/validate-test/', 'type' => 'docs'],
                    ['label' => 'n8n Webhook Node Documentation', 'url' => 'https://docs.n8n.io/integrations/builtin/core-nodes/n8n-nodes-base.webhook/', 'type' => 'docs'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
Payment webhooks are **at-least-once** delivery systems, not exactly-once. If an n8n workflow inserts a ledger row before checking whether `payment.captured` was already processed, every network timeout or Razorpay retry silently inflates your revenue report.

## The Three Failure Modes We Observed

1. **Verifying signatures against parsed JSON instead of raw bytes.** Express/Nginx or middleware that re-serializes JSON changes whitespace or key order, breaking HMAC-SHA256 verification.
2. **Non-atomic read-then-insert checks.** Checking `SELECT id FROM orders WHERE gateway_payment_id = ?` in one node and inserting in another still races when two retries arrive 40ms apart.
3. **Treating gross settlement as net revenue.** Without splitting Razorpay's fee and 18% GST at ingestion time, finance teams end up reconciling CSVs manually at month-end.

## The Production Fix

Enforce idempotency at the database layer using a `UNIQUE` index on `gateway_payment_id` and `INSERT ... ON DUPLICATE KEY UPDATE` (or `INSERT IGNORE`), returning HTTP `200` immediately on duplicates so Razorpay stops retrying.

```sql
CREATE TABLE payment_ledger (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    gateway_payment_id VARCHAR(64) NOT NULL UNIQUE,
    order_ref VARCHAR(64) NOT NULL,
    gross_paise INT UNSIGNED NOT NULL,
    fee_paise INT UNSIGNED NOT NULL DEFAULT 0,
    gst_paise INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## When Not to Build This in n8n

If you process under 30 payments a month or already run Zoho Books / Tally bank feeds with automatic gateway matching, a custom n8n reconciliation pipeline adds maintenance overhead you do not need.
MD,
            ],
            [
                'slug' => 'mcp-server-production-security-checklist',
                'listing_slug' => 'official-mcp-reference-servers',
                'kicker' => 'CHECKLIST',
                'kind' => 'checklist',
                'pillar' => 'developer-tools',
                'section' => 'developer-tools',
                'title' => 'MCP Server Production Security: Scopes & Blast Radius',
                'deck' => 'Bind stdio MCP servers to read-only DB roles, restrict filesystem allowlists, and require OAuth on remote HTTP. A 5-point production checklist.',
                'read_minutes' => 6,
                'is_featured' => false,
                'published_at' => now()->subDays(3),
                'tags' => ['mcp', 'security', 'postgres', 'agents'],
                'sources' => [
                    ['label' => 'Model Context Protocol Specification', 'url' => 'https://modelcontextprotocol.io/specification/', 'type' => 'docs'],
                    ['label' => 'MCP Reference Servers Repository', 'url' => 'https://github.com/modelcontextprotocol/servers', 'type' => 'github_repo'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
Model Context Protocol (MCP) servers give coding and workflow agents direct tool calls into databases, filesystems, and internal APIs. Most teams ship them with the same credentials they use for local development—turning a single prompt-injection into full-database access.

## 5 Non-Negotiable Guardrails Before Shipping MCP

1. **Dedicated Database Role (`SELECT`-only).** Never pass your application's `root` or `laravel` DB user to a Postgres/MySQL MCP server. Create a role restricted to non-PII tables and `SELECT` grants.
2. **Explicit Directory Allowlists.** If using the filesystem server, scope it to a single workspace subdirectory—never `$HOME`, `/`, or a directory containing `.env` or SSH keys.
3. **Read-Only Transactions + Statement Timeouts.** Wrap agent queries in `SET TRANSACTION READ ONLY` and a `3000ms` statement timeout so a bad `JOIN` cannot lock production tables.
4. **No Public Unauthenticated SSE/HTTP.** Keep `stdio` local. If you expose remote MCP over Streamable HTTP, enforce short-lived OAuth2/bearer tokens and per-tool scopes.
5. **Log Tool Invocations.** Record tool name, argument keys (redacting secrets), and latency so you can audit unexpected agent behavior.
MD,
            ],
            [
                'slug' => 'groq-llama-vs-openai-gpt4o-mini-workflow-triage',
                'listing_slug' => 'support-triage-sla-groq-n8n',
                'kicker' => 'BENCHMARK',
                'kind' => 'dispatch',
                'pillar' => 'research',
                'section' => 'research',
                'title' => 'Groq Llama 3.3 70B vs GPT-4o-mini for Workflow Triage',
                'deck' => 'Compare Groq Llama 3.3 70B and OpenAI GPT-4o-mini on webhook latency, strict JSON schema adherence, and fallback design for production triage.',
                'read_minutes' => 6,
                'is_featured' => false,
                'published_at' => now()->subDays(2),
                'tags' => ['groq', 'openai', 'benchmarks', 'cost'],
                'sources' => [
                    ['label' => 'Groq Pricing & Models', 'url' => 'https://groq.com/pricing/', 'type' => 'official_blog'],
                    ['label' => 'OpenAI API Pricing', 'url' => 'https://openai.com/api/pricing/', 'type' => 'official_blog'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
For high-volume automation (support triage, lead scoring, webhook enrichment), model intelligence matters less than **p95 latency, JSON schema adherence, and cost per 1,000 runs**.

## Where Each Model Wins

- **Groq (Llama 3.3 70B):** Excels in synchronous webhook pipelines where total workflow execution must finish under `1,000ms` (for example, Slack slash commands or real-time ticket routing). Keep prompts concise (~600–800 input tokens) and pair with a deterministic JSON fallback parser.
- **OpenAI (GPT-4o-mini):** Stronger out-of-the-box strict `response_format` JSON Schema enforcement when schemas have nested arrays or 10+ enum fields, with predictable batch pricing.

## Operational Rule for Production Workflows

Never hard-couple an n8n workflow to a single provider without a timeout (`5,000ms`) and a deterministic rule-based fallback. When an upstream LLM returns `429` or `503`, a keyword/regex fallback keeps your SLA intact while queueing the item for retry.
MD,
            ],
            [
                'slug' => 'silent-webhook-failures-n8n-dlq-pattern',
                'listing_slug' => 'n8n-dlq-slack-alerting-pattern',
                'kicker' => 'BLUEPRINT',
                'kind' => 'dispatch',
                'pillar' => 'automation',
                'section' => 'automation',
                'title' => 'Fixing Silent Webhook Failures in n8n with a DLQ Pattern',
                'deck' => 'Capture failed n8n webhook payloads in a MySQL dead-letter table with Slack alerts and safe capped retries. Includes SQL schema and replay logic.',
                'read_minutes' => 6,
                'is_featured' => false,
                'published_at' => now()->subDay(),
                'tags' => ['n8n', 'reliability', 'slack', 'dlq'],
                'sources' => [
                    ['label' => 'n8n Executions & Error Handling', 'url' => 'https://docs.n8n.io/workflows/executions/', 'type' => 'docs'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
Most automation teams discover a broken webhook only when a customer emails asking where their invoice or onboarding link went. By then, the original payload may already be purged from short retention logs.

## The Dead-Letter Queue (DLQ) Pattern

Instead of relying solely on email alerts from n8n's Error Trigger:

1. **Persist the sanitized event** (`workflow_id`, `execution_id`, `error_message`, redacted `payload_json`) into a `dlq_events` table.
2. **Send one actionable Slack message** containing the failing node name and direct execution URL.
3. **Add a manual or scheduled replay trigger** that reads `status = 'pending'` rows, caps `retry_count <= 3`, and marks `resolved_at` once reprocessed.

This turns a 30-minute incident hunt into a 10-second replay.
MD,
            ],
            [
                'slug' => 'repo-scoped-skill-md-vs-long-system-prompts',
                'listing_slug' => 'laravel-filament-production-skill',
                'kicker' => 'ESSAY',
                'kind' => 'essay',
                'pillar' => 'developer-tools',
                'section' => 'developer-tools',
                'title' => 'Why Coding Agents Need Repo-Scoped SKILL.md Contracts, Not Giant Prompts',
                'deck' => 'Keep agent instructions modular, versioned in git, and scoped to actual build/test commands in your repository.',
                'read_minutes' => 4,
                'is_featured' => false,
                'published_at' => now()->subHours(12),
                'tags' => ['skills', 'cursor', 'claude', 'laravel'],
                'sources' => [
                    ['label' => 'Laravel 13 Documentation', 'url' => 'https://laravel.com/docs/13.x', 'type' => 'docs'],
                    ['label' => 'Filament 3 Documentation', 'url' => 'https://filamentphp.com/docs/3.x', 'type' => 'docs'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
Stuffing 2,000 lines of architectural preferences into a global chat prompt degrades instruction adherence and wastes context window on unrelated rules.

## The Contract Approach

A repo-scoped `SKILL.md` works because it is **lazily loaded only when the task matches its domain**:

- **Trigger clarity:** State exact file paths, framework versions (`Laravel 13`, `Filament 3.3`), and verification commands (`vendor/bin/pint`, `php artisan test --compact`).
- **Zero ambiguity:** Replace vague advice (*"write clean code"*) with concrete constraints (*"always use FormRequests and explicit return types"*).
- **Versioned alongside code:** When you upgrade a framework or add a new queue/payment pattern, update the skill in the same commit.
MD,
            ],
            [
                'slug' => 'what-is-harness-engineering',
                'listing_slug' => null,
                'kicker' => 'PILLAR GUIDE',
                'kind' => 'essay',
                'pillar' => 'ai-agents',
                'section' => 'ai-agents',
                'title' => 'What Is Harness Engineering? Designing Reliable Agent Execution Loops',
                'deck' => 'Why production AI agents succeed or fail based on their execution harness—tool schemas, state checkpoints, sandboxing, and verification gates—rather than prompt wording alone.',
                'read_minutes' => 8,
                'is_featured' => true,
                'published_at' => now()->subHours(18),
                'tags' => ['ai-agents', 'harness-engineering', 'orchestration', 'reliability'],
                'sources' => [
                    ['label' => 'Anthropic: Building Effective Agents', 'url' => 'https://www.anthropic.com/research/building-effective-agents', 'type' => 'official_blog'],
                    ['label' => 'Model Context Protocol Specification', 'url' => 'https://modelcontextprotocol.io/specification', 'type' => 'docs'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
Most agent demos break in production not because the underlying language model is weak, but because the **execution harness** around the model lacks deterministic boundaries.

## What the Agent Harness Actually Owns

Harness engineering is the discipline of designing the runtime wrapper around an LLM:

1. **Tool contracts and schema validation:** Strict input/output schemas that reject malformed tool arguments before side effects occur.
2. **Context and memory budgeting:** Explicit compaction, retrieval boundaries, and state persistence across multi-step runs.
3. **Verification and human-in-the-loop gates:** Separating read-only exploration from irreversible mutations (database writes, emails, payments).

## From Prompts to Systems

When you treat the model as one component inside a typed, observable state machine, agent reliability becomes measurable and debuggable.
MD,
            ],
            [
                'slug' => 'n8n-ai-automation-workflows',
                'listing_slug' => 'razorpay-gst-reconciliation-n8n',
                'kicker' => 'BLUEPRINT',
                'kind' => 'checklist',
                'pillar' => 'automation',
                'section' => 'automation',
                'title' => 'Production n8n AI Automation Workflows: Patterns, Guardrails & Blueprints',
                'deck' => 'How to structure n8n AI workflows with webhook idempotency, dead-letter queues, structured LLM outputs, and predictable per-run cost.',
                'read_minutes' => 7,
                'is_featured' => true,
                'published_at' => now()->subHours(10),
                'tags' => ['n8n', 'automation', 'workflows', 'webhooks'],
                'sources' => [
                    ['label' => 'n8n AI Workflow Documentation', 'url' => 'https://docs.n8n.io/advanced-ai/', 'type' => 'docs'],
                ],
                'attachments' => [
                    ['label' => 'n8n Lead Enrichment & CRM Sync Blueprint', 'format' => 'n8n JSON', 'url' => 'https://n8n.io/workflows/'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
An n8n workflow that works on five test payloads will often fail silently at 500 runs a day unless you design for retries, rate limits, and schema drift.

## Core Production Patterns

- **Idempotent triggers:** Deduplicate incoming webhook events by provider event ID before calling any LLM node.
- **Structured output parsing:** Enforce JSON schemas on model responses and route parse failures to a dead-letter table instead of crashing the execution.
- **Cost guardrails:** Log token usage per workflow execution and set hard cap alerts before a loop drains your API budget.
MD,
            ],
            [
                'slug' => 'best-mcp-servers',
                'listing_slug' => null,
                'kicker' => 'DIRECTORY GUIDE',
                'kind' => 'teardown',
                'pillar' => 'developer-tools',
                'section' => 'developer-tools',
                'title' => 'Best MCP Servers for AI Coding & Automation Workflows',
                'deck' => 'A practical breakdown of Model Context Protocol servers for filesystem, database, browser, and repository tooling—and how to scope permissions safely.',
                'read_minutes' => 6,
                'is_featured' => true,
                'published_at' => now()->subHours(8),
                'tags' => ['mcp', 'developer-tools', 'claude', 'cursor'],
                'sources' => [
                    ['label' => 'MCP Official Servers Repository', 'url' => 'https://github.com/modelcontextprotocol/servers', 'type' => 'github_repo'],
                    ['label' => 'Model Context Protocol Docs', 'url' => 'https://modelcontextprotocol.io/', 'type' => 'docs'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
The **Model Context Protocol (MCP)** standardizes how AI clients connect to external tools, databases, and APIs without bespoke glue code per IDE.

## How to Evaluate an MCP Server

1. **Read-only vs. mutating surface:** Prefer servers that expose explicit read-only modes for production databases.
2. **Transport & auth clarity:** Verify whether the server uses local `stdio` or authenticated HTTP/SSE with scoped tokens.
3. **Token footprint:** Avoid servers that dump dozens of verbose tool schemas into context when you only need three operations.
MD,
            ],
            [
                'slug' => 'build-ai-agent-with-langgraph',
                'listing_slug' => null,
                'kicker' => 'TUTORIAL',
                'kind' => 'checklist',
                'pillar' => 'ai-agents',
                'section' => 'tutorials',
                'title' => 'How to Build a Stateful AI Agent with LangGraph: Step-by-Step Guide',
                'deck' => 'Implement a typed state graph with tool-calling nodes, conditional routing, and human-approval checkpoints.',
                'read_minutes' => 9,
                'is_featured' => true,
                'published_at' => now()->subHours(6),
                'tags' => ['langgraph', 'tutorials', 'ai-agents', 'python'],
                'sources' => [
                    ['label' => 'LangGraph Documentation', 'url' => 'https://langchain-ai.github.io/langgraph/', 'type' => 'docs'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
When an agent workflow needs cycles, conditional branching, and durable checkpoints, a directed graph gives you explicit control over every transition.

## Implementation Steps

1. **Define the typed state:** Keep messages, intermediate artifacts, and retry counters in a single explicit state schema.
2. **Isolate tool execution:** Route model tool calls to a dedicated tool node with clear error return values.
3. **Add a checkpointer:** Persist state between steps so long-running tasks can pause for human review and resume cleanly.
MD,
            ],
            [
                'slug' => 'agent-reliability-and-error-budgets',
                'listing_slug' => null,
                'kicker' => 'RESEARCH',
                'kind' => 'dispatch',
                'pillar' => 'research',
                'section' => 'research',
                'title' => 'Measuring Agent Reliability: Why Single-Step Accuracy Compounds Downward',
                'deck' => 'A practical framework for error budgets, step-level verification, and fallback routing in multi-step AI pipelines.',
                'read_minutes' => 5,
                'is_featured' => true,
                'published_at' => now()->subHours(4),
                'tags' => ['research', 'reliability', 'benchmarks', 'ai-agents'],
                'sources' => [
                    ['label' => 'TriqFlow Editorial Standards', 'url' => 'https://triqflow.com/about', 'type' => 'official_blog'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
Even a 95% per-step success rate drops to roughly 60% end-to-end reliability across a 10-step autonomous chain if failures are not caught and retried at each boundary.

## Designing an Agent Error Budget

- **Measure per-node pass rates** rather than only final task completion.
- **Insert deterministic validators** (JSON schema checks, SQL dry-runs, type checks) between probabilistic model calls.
- **Route ambiguous states** to a cheaper verification pass or human review queue instead of silent retries.

For implementation details, see [What Is Harness Engineering](/ai-agents/what-is-harness-engineering) and our [Tutorials](/tutorials) section.
MD,
            ],
            [
                'slug' => 'ai-intelligence-shift-from-chat-to-agentic-harnesses',
                'listing_slug' => null,
                'kicker' => 'AI INTELLIGENCE',
                'kind' => 'dispatch',
                'pillar' => 'ai-news',
                'section' => 'ai-news',
                'title' => 'Why AI Engineering Shifted From Prompts to Agent Harnesses',
                'deck' => 'Model releases now compete on tool-calling reliability, MCP compatibility, and latency rather than raw chat benchmarks. Here is what changed.',
                'read_minutes' => 6,
                'is_featured' => true,
                'published_at' => now()->subHours(2),
                'tags' => ['ai-news', 'mcp', 'ai-agents', 'infrastructure'],
                'sources' => [
                    ['label' => 'Anthropic: Building Effective Agents', 'url' => 'https://www.anthropic.com/research/building-effective-agents', 'type' => 'official_blog'],
                    ['label' => 'Model Context Protocol Specification', 'url' => 'https://modelcontextprotocol.io/specification/', 'type' => 'docs'],
                ],
                'editorial_checks' => ['primary_source_verified', 'claims_verified', 'fact_opinion_separated'],
                'body' => <<<'MD'
The center of gravity in production AI has moved out of single-turn chat boxes and into **typed, observable execution harnesses** connected to real tools via the Model Context Protocol (MCP).

## What Changed for Engineering Teams?

Teams shipping production systems no longer evaluate models solely on MMLU or creative writing. Instead, procurement and architecture decisions center on three operational metrics:

| Evaluation Dimension | Old Chat-First Era | Current Harness-First Era |
|---|---|---|
| **Primary Interface** | Unstructured system prompt | Typed JSON schemas + MCP tools |
| **Failure Handling** | Manual user re-prompting | Deterministic validators + DLQ retries |
| **Cost Control** | Flat per-seat assumptions | Per-run token budgets & tiered routing |

Explore our deep dives in [AI Agents & Engineering](/ai-agents), [Automation Workflows](/automation), and [Developer Tools](/developer-tools), or [submit your own AI agent or workflow](/submit) for editorial review.
MD,
            ],
        ];

        foreach ($posts as $post) {
            $listingSlug = $post['listing_slug'];
            unset($post['listing_slug']);

            Post::updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, [
                    'user_id' => $author->id,
                    'listing_id' => $listings[$listingSlug] ?? null,
                    'status' => 'published',
                ])
            );
        }
    }
}
