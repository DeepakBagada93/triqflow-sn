---
name: triqflow-content-engine
description: End-to-end content creation, Deepak Bagada high-E-E-A-T authorship, dwell-time engineering, SEO/AEO/GEO, crawl-budget protection, and new-URL indexing workflow for TriqFlow (triqflow.com). Activate when writing or auditing articles, dispatches, teardowns, checklists, essays, or listing editorial copy (`Post` and `Listing`), or when optimizing sitemaps, `robots.txt`, `llms.txt`, RSS feeds, structured data, and indexing pipelines.
---

# TriqFlow Content, High-E-E-A-T, Dwell-Time & Indexing Engine

> **Brand:** TriqFlow — **Discover. Build. Automate.**
> **Lead Author & Editor-in-Chief:** **Deepak Bagada** ([deepakbagada.in](https://deepakbagada.in/)) — AI Agent Architect, Full-Stack Web Developer & Automation Engineer, Founder of [SaaSNext](https://saasnext.in/).

TriqFlow is a global AI intelligence and automation engineering platform connecting AI knowledge with practical implementation. Every piece of content must justify its crawl and reader attention: **primary-source verified, hands-on tested, and engineered to hold reader dwell time.**

### Core Content Pillars & Top-Level Sections
Every weekly cycle must feed the 5 core pillars (plus cross-pillar `tutorials`):
1. **`ai-news` — AI Intelligence (20%):** Breaking model releases, industry analysis, weekly AI roundups, and primary-source research summaries (`/ai-news`).
2. **`ai-agents` — AI Agents & Engineering (25%):** Harness engineering, agent memory systems, multi-agent orchestration, production RAG, and vetted agent packs (`/ai-agents`).
3. **`automation` — AI Automation & Workflows (25%):** Practical n8n blueprints, WhatsApp/CRM/lead-gen pipelines, API orchestration, and downloadable workflow templates (`/automation`).
4. **`developer-tools` — AI Developer Tools (15%):** MCP servers, inference APIs (OpenRouter vs. Groq vs. direct), coding agents, `SKILL.md` / Claude rules, and open-source repo reviews (`/developer-tools`).
5. **`research` — AI Experiments & Case Studies (15%):** Original, reproducible experiments, real token/latency benchmarks (never fabricated), and production implementation diaries (`/research`).
6. **`tutorials` — Implementation Guides:** Cross-pillar step-by-step build guides (`/tutorials`).

---

## 1. Live MySQL Database Storage & Trending Topic Discovery

### Database-First Storage (Live Production MySQL Only — Zero Local DB, Zero Static Files)
- **All content lives exclusively in the live production MySQL database** (`u775719140_triqflow` on Hostinger at `domains/triqflow.com/app`, managed via `/admin` Filament or Eloquent/`php artisan tinker` over SSH).
- **Do NOT use or create a local database** for content. Never store or stage articles/listings in a local MySQL/SQLite database, never store articles as static Blade/Markdown files, and never push routine git commits just to publish a new article (keeps CI/CD clean and indexing stable).
- **Mandatory SSH Connection for All Content Operations** (querying, publishing, scheduling, updating):
  ```bash
  ssh -i ~/.ssh/triqflow_hostinger_ed25519 -p 65002 u775719140@86.38.243.124 "cd domains/triqflow.com/app && php artisan tinker --execute '...'"
  ```
- **Mandatory Pre-Flight Deduplication & Calendar Check (`.agents/MEMORY.md` + Live DB):**
  1. Read [.agents/MEMORY.md](file:///Users/deepakbagada/triqflow/.agents/MEMORY.md) first to review all published, scheduled, and deferred topics across **both** `posts` and `listings`.
  2. Query existing `posts` (`slug`, `title`, `pillar`, `published_at`) and `listings` (`slug`, `title`, `published_at`) **directly on live production** to prevent duplicate slugs, repeating angles, or keyword cannibalization.
  3. Check the **Unified Crawl & Indexing Budget** (Phase 0–3 in Section 8) across combined `Post` + `Listing` URLs before assigning a `published_at` slot—never exceed the daily/weekly `sitemap.xml` cap.
  4. Immediately after saving a new or scheduled `Post` to live MySQL, append it to [.agents/MEMORY.md](file:///Users/deepakbagada/triqflow/.agents/MEMORY.md).

### Stage 0 — Trending & High-CTR Topic Discovery (Mandatory Before Writing)
Every article or free digital product must target **active, high-trending, high-search-demand topics**—never generic evergreen filler:
1. **Primary Trend Sources to Check First:**
   - **Official Releases & Changelogs:** Anthropic, OpenAI, Google Gemini, Meta Llama, Groq, OpenRouter, n8n, LangGraph, and Model Context Protocol (MCP) GitHub releases.
   - **Developer Pulse:** GitHub Trending (`ai-agents`, `mcp-server`, `n8n-workflows`), Hacker News front page, and practitioner discussions (`r/LocalLLaMA`, `r/n8n`, `r/AI_Agents`).
   - **High-CTR Formats:** Head-to-head engineering comparisons (`X vs Y` latency/cost/DX), breaking infrastructure shifts, production failure teardowns, and reproducible benchmarks.
2. **Topic Scoring Gate (Pick Only High-Trending Winners):**
   - Score each candidate topic (`1–10`) on: **Trend Velocity** (happening now / rising search), **Practical Implementation Value** (can we ship code, SQL, or a free `.zip`?), and **Pillar Fit** (`ai-news`, `ai-agents`, `automation`, `developer-tools`, `research`, `tutorials`). Only write topics scoring `>= 7/10`.

---

## 2. Content Types & TriqFlow Data Model

### Editorial Articles (`App\Models\Post` -> `/{section}/{slug}`)
Choose the exact `pillar`, `section` (`Post::SECTIONS`), and `kind` (`Post::KINDS`):
- `teardown`: Deep architectural dissection of a real workflow, tool, or listing (link `listing_id` when covering a catalog item).
- `dispatch`: Original benchmark, release analysis, or field report with primary-source data.
- `checklist`: Production-hardening runbook (auth, retries, idempotency, alerting, cost caps).
- `essay`: Opinionated engineering thesis backed by observed production patterns.

Required fields for every `Post`:
- `title`: **50–60 chars** (SEO + CTR optimized: primary keyword front-loaded, clear outcome/comparison/benchmark hook, zero clickbait, zero square brackets `[ ]`).
- `slug`: Clean kebab-case, primary-keyword-focused, immutable after publish.
- `pillar` & `section`: One of `ai-news`, `ai-agents`, `automation`, `developer-tools`, `research` (plus `tutorials` for `section`).
- `kicker`: Short uppercase label (e.g., `PILLAR GUIDE`, `TEARDOWN`, `BLUEPRINT`, `BENCHMARK`).
- `cover_image` & `cover_image_alt`: 16:9 thumbnail path (`images/posts/<slug>.png` or `.jpg`) + descriptive SEO `alt` text.
- `deck`: **145–158 chars** — doubles as `meta_description` and an **AEO answer-first summary** (lead with the direct answer/verdict + primary keyword + concrete outcome so Google SERPs, AI Overviews, and Perplexity extract it verbatim).
- `body`: Markdown, **at least 1,500 words (1,500–1,800 words)** for every workflow, AI agent, developer tool, tutorial, teardown, or research piece (deeply detailed, high-E-E-A-T, high-value, zero fluff; never `< 1,500` words on flagship/pillar content).
- `sources`: Structured JSON array of 2–4 primary sources: `[{"label": "...", "url": "https://...", "type": "official_blog|docs|paper|github_repo|benchmark"}]`.
- `editorial_checks`: Must pass `primary_source_verified`, `claims_verified`, `fact_opinion_separated` (and `hands_on_tested` when claiming hands-on runs).
- `attachments`: Optional downloadable templates/blueprints (`[{"label": "...", "format": "n8n JSON", "url": "https://..."}]`) surfaced on the article and `/resources`.
- `tags`: 2–4 concise lowercase tags.
- `read_minutes`: Accurate integer at ~220 wpm (typically `7–9` min for a `1,500+`-word piece).
- `published_at` & `last_reviewed_at`: Honest dates; both rendered visibly on the article page.
- `listing_id`: Set whenever the piece analyzes a catalog listing so the sidebar card and listing dispatch rail cross-link.

### Listing Editorial Copy (`App\Models\Listing` -> `/p/{slug}`)
Whether it is an **AI Agent**, **n8n/Make Workflow**, **MCP Server**, or **Skill/Rule Pack**, every listing must carry detailed, high-E-E-A-T, practitioner-grade copy (never a short 2-line stub):
- **Rollout Model:** Launch with **free** skills, workflows, and agent packs (`listing_type = 'free_directory'`, `price = 0`) to build traffic, backlinks, and `/newsletter` subscribers; introduce `paid_product` packs in a later phase. Use [.agents/skills/triqflow-digital-product-studio/SKILL.md](file:///Users/deepakbagada/triqflow/.agents/skills/triqflow-digital-product-studio/SKILL.md) to build, ZIP, and document deliverables.
- `tagline`: One-line concrete outcome (what it automates + stack).
- `description`: Detailed engineering breakdown (minimum 250+ words) covering system architecture, exact inputs/outputs, failure-mode & retry handling, rate-limit behavior, and real-world use cases.
- `setup_guide`: Complete, copy-pasteable environment variables, database/credential setup, import/install commands, and smoke-test verification steps.
- `editor_notes`: **"Who should NOT use this"** — honest constraints, minimum volume, or stack prerequisites.
- `cost_per_run`: Verifiable unit economics (e.g., `INR 0.40 / lead`, `$0.002 / run`, or `INR 0.00 (self-hosted)`).

---

## 3. High-E-E-A-T Authorship (`deepakbagada.in`)

Every article must carry verifiable practitioner authority—never anonymous or generic AI-sounding copy:

1. **Author Attribution & `Person` Schema**
   - Attribute engineering pieces to **Deepak Bagada** (or a verified contributor with a populated `/authors/{slug}` profile).
   - Ensure the author profile includes `slug`, `editorial_role`, `bio`, `website_url` (`https://deepakbagada.in/`), `github_url`, and `x_url` so `Person` JSON-LD `sameAs` links resolve to real external authority.
2. **Experience (First-Hand Practitioner Proof)**
   - Write in an authentic engineering voice grounded in real systems built in Laravel, Next.js, n8n, MCP, and multi-agent pipelines.
   - Document exact versions, node counts, latency, token/API cost, and real failure modes observed. Never fabricate benchmarks or metrics.
   - Open with the concrete problem, failure mode, or measurement in the first 2 sentences—never *"In today's fast-paced AI world..."*.
3. **Expertise (Production Depth)**
   - Include runnable configuration snippets, SQL/PHP/TypeScript/JSON examples, webhook retry/idempotency logic, or cost formulas.
   - Compare trade-offs explicitly (e.g., Groq vs. OpenRouter vs. direct provider APIs; n8n vs. Make webhook limits).
4. **Authoritativeness (Co-Citation & Internal Graph)**
   - Cite 2–4 primary sources in `sources` with explicit `type` (`official_blog`, `docs`, `paper`, `github_repo`, `benchmark`). Never cite content farms.
   - Link internally to `/authors/{slug}`, sibling `/{section}/{slug}` guides, `/resources`, and `/p/{listing}`.
5. **Trustworthiness (Transparency & Freshness)**
   - Separate empirical facts/measurements from editorial opinion.
   - State limitations and who should **not** use a tool (`editor_notes`).
   - Only update `last_reviewed_at` / `updated_at` when benchmarks, pricing, or code actually change.

### Anti-Fluff Blocklist
Reject and rewrite any draft containing:
- Empty AI clichés: *"game-changer"*, *"revolutionize"*, *"unlock the power of"*, *"in conclusion"*, *"delve into"*, *"seamless"*, *"cutting-edge"*, *"elevate your"*, *"tapestry"*.
- Unsourced claims (*"10x faster"*, *"saves hours"* without a baseline measurement).
- Duplicate boilerplate paragraphs across articles or listings.

---

## 4. Dwell Time & Reader Retention Engineering

High dwell time and low bounce rate signal real reader satisfaction to search engines. Every article must be structured to hold attention from first scroll to final CTA:

1. **Above-the-Fold Hook (0–5 Seconds)**
   - Pair a sharp `title` + answer-first `deck` with a 2-sentence opening that states the exact problem, cost, or architectural stake immediately.
2. **Pattern Interrupts Every 200–300 Words**
   - Never ship long walls of prose. Break up every section with:
     - **Markdown comparison tables** (e.g., latency, cost per 1M tokens, pros/cons, "Best for").
     - **Copy-pasteable code, SQL, or JSON blocks** with concise explanations of *why* each line exists.
     - **Numbered checklists & failure-mode callouts** (*"The 3 Failure Modes We Observed"*).
3. **Actionable Payoffs, CTAs & Downloads**
   - Attach downloadable workflow JSONs, blueprints, or starter configs via `attachments` so readers stay to inspect and download them.
   - **Contextual CTAs (2 per article — 1 mid-article, 1 closing):**
     - *Mid-article CTA:* Point readers to a relevant blueprint on `/resources`, a linked `/p/{listing}` pack, or `/submit` if they want to list their own workflow/agent.
     - *Closing CTA:* Drive a single clear next action — subscribe via `/newsletter`, explore the parent `/{section}` hub, or submit an agent/workflow at `/submit`. Never stack multiple competing CTAs in one paragraph.
4. **Internal Linking & Recirculation Graph (3–5 Links Mandatory)**
   - Every 1,500+ word article must include **3–5 contextual internal links** using descriptive anchor text (never *"click here"*):
     1. **1 link** to the parent section hub (`/{section}`, e.g., `/ai-agents`, `/automation`, `/developer-tools`).
     2. **1–2 links** to sibling `/{section}/{slug}` articles or `/tutorials/{slug}` guides that expand on a sub-topic.
     3. **1 link** to a relevant `/p/{listing}` pack, `/resources`, or `/submit` (community agent/workflow submission).
     4. **1 link** to `/authors/{slug}` or `/about` when referencing methodology or author credentials.

---

## 5. Technical SEO, AEO, GEO & Thumbnail Media Pipeline

### Thumbnail Generation & Copyright-Free Stock Fallback
Every published article must have a crisp `16:9` thumbnail saved locally under `public/images/posts/<slug>.png` (or `.jpg`) with descriptive `cover_image_alt` text:
1. **Primary (AI Image Generation):** Use the `image-generator` subagent (or Flux / Nano Banana) to generate a custom `16:9` minimalist technical editorial visual matching TriqFlow's palette (`#F7F3EC` paper, `#171412` ink, `#B93C22` terracotta accent, zero text/watermarks) saved to `public/images/posts/<slug>.png`.
2. **Fallback (Copyright-Free Stock Images):** If AI image generation fails, hits quota (`429`), or is unavailable, download a verified **copyright-free / CC0 stock photo** (Unsplash, Pexels, or Wikimedia Commons public domain) locally to `public/images/posts/<slug>.jpg` and set `cover_image` + `cover_image_alt`. Never hotlink external image URLs or use copyrighted assets.

- **SEO + CTR Meta Title Formula (`title` — 50–60 chars):**
  - Front-load the exact target keyword + concrete engineering angle (comparison, architecture, cost, or step-by-step outcome).
  - *Examples:*
    - `Best MCP Servers for AI Coding & Automation (Tested)`
    - `What Is Harness Engineering? Agent Execution Loops`
    - `n8n AI Automation Workflows: Guardrails & Blueprints`
- **AEO + SEO Meta Description Formula (`deck` — 145–158 chars):**
  - Sentence 1: Direct 15–20 word answer to the core search query (contains primary keyword).
  - Sentence 2: Concrete proof/outcome + subtle reason to click (code, benchmarks, or blueprint).
  - *Example:* *"Harness engineering designs the typed tool schemas, state checkpoints, and guardrails around an LLM. Learn the production loop with runnable patterns."*
- **Answer-First Structure (AEO/GEO):** Place a direct 40–60 word answer or verdict immediately under question-phrased H2 headings and in `deck` so Google AI Overviews, Perplexity, ChatGPT Search, and Claude can extract clean citations.
- **Heading Hierarchy:** Single `<h1>` matching `title`; logical `<h2>` -> `<h3>` tree; include at least 2 question- or task-phrased H2s matching real developer search queries.
- **Structured Data (JSON-LD):**
  - `NewsArticle` for `ai-news` and `TechArticle` for engineering sections (`ai-agents`, `automation`, `developer-tools`, `tutorials`, `research`).
  - `BreadcrumbList` pointing to `/{section}` and `/{section}/{slug}`.
  - `Person` schema on articles and `/authors/{slug}` with `sameAs` links (including `https://deepakbagada.in/`).
- **Canonical & Social Cards:**
  - Every indexable page emits `<link rel="canonical" href="...">` matching its permanent URL.
  - Every published `Listing` and `Post` resolves a 200 `image/png` 1200×630 card at `/og/listing/{slug}.png` and `/og/post/{slug}.png`.
- **Machine-Readable Discovery:**
  - `/llms.txt` (`PageController@llms`) lists the 6 sections, `/resources`, `/authors`, `/about`, published listings, latest 20 articles with permanent URLs, citation instructions, and `Last-Modified`.
  - `/feed.xml` (`PageController@feed`) merges published posts and listing updates sorted by recency.

---

## 6. Crawl Budget Protection Guidelines (Mandatory Verification)

Every piece of generated content and route change **must** comply with TriqFlow's crawl-budget rules:

1. **Block Low-Value / Non-Canonical Paths in `public/robots.txt`**
   - Disallow `/admin`, `/orders`, `/download`, `/saved`, `/search`, `/login`, `/register`, `/api`, `/checkout`.
   - Declare `Sitemap: https://triqflow.com/sitemap.xml`.
2. **Keep `/sitemap.xml` Strictly Clean (`PageController@sitemap`)**
   - Include ONLY `status = 'published'` records (`scopePublished()`). Never include `draft`, `pending_review`, `archived`, or future-scheduled items.
   - Never include paginated `?page=`, `?sort=`, `?q=`, `/market?category=*` filter URLs, or low-value utility pages like `/contact` in `sitemap.xml`.
   - Cache `sitemap.xml` (and clear via `php artisan optimize:clear` on publish) so response time stays fast.
   - Emit `<meta name="robots" content="noindex, follow">` on filtered/paginated views (`listings/index.blade.php`, `sections/show.blade.php`) when query parameters are active.
   - Set `<lastmod>` from real content timestamps (`last_reviewed_at` / `published_at` / `updated_at`) — never fake-touch timestamps.
3. **Eliminate Thin, Duplicate & Orphan Pages**
   - Never publish `< 600`-word thin posts or listings missing `description` + `setup_guide`.
   - Every published article must be reachable within 2 clicks from `/` (keep `/` dispatches linking 6–8+ recent articles) or its `/{section}` hub and cross-linked from at least one sibling article or listing.
   - Never duplicate the `$featured` post in the `$posts` grid on `/{section}` hubs, and never duplicate `/free-directory` listing grids on `/resources`.
4. **Prevent Soft-404s, Host Duplicates & Redirect Chains**
   - Enforce a `301` redirect from `www.triqflow.com` to apex `https://triqflow.com/` in `public/.htaccess`.
   - Unpublished `Post` or `Listing` slugs must return `404`, not `200` empty shells.
   - Internal links must point directly to final canonical `/{section}/{slug}` URLs (never `/news/{slug}`, `/workflows`, `/mcp-directory`, or `/subscribe`, which `301` redirect).
   - Accessing a post under a mismatched `/{section}/{slug}` must `301` redirect to its canonical `$post->url()`.

---

## 7. New URL Indexing Pipeline (Publish -> Index Loop)

Execute this sequence one-by-one for every new or materially updated `Post` or `Listing`:

1. **Pre-Publish Gate**
   - Verify `slug` is final and clean; `pillar` and `section` are set correctly.
   - Verify `title` is **50–60 chars** (primary keyword front-loaded) and `deck` is **145–158 chars** (AEO answer-first summary).
   - Verify `body` hits **at least 1,500 words (1,500–1,800 words)** for articles—whether workflow, AI agent, MCP, tutorial, or teardown—with zero anti-fluff blocklist phrases, and verify `Listing` `description` is detailed (`250+` words) with complete `setup_guide` and `editor_notes`.
   - Verify `sources` has 2–4 working primary URLs with `type`, and `editorial_checks` are completed.
   - Verify dwell-time & conversion elements: comparison table or runnable code block, **3–5 contextual internal links**, and **2 CTAs** (1 mid-article + 1 closing).
2. **Publish & Schedule Directly in Live Production MySQL**
   - Set `status = 'published'` and `published_at <= now()` (or a future UTC `published_at` for scheduled posts; `03:30:00 UTC` = `09:00:00 IST`).
   - **Write directly to live production MySQL (`u775719140_triqflow`) — never to a local database:** Create, schedule, or update `Post` and `Listing` records directly on Hostinger via SSH (`ssh -i ~/.ssh/triqflow_hostinger_ed25519 -p 65002 u775719140@86.38.243.124`, `cd domains/triqflow.com/app`) using `php artisan tinker`, or via `/admin` Filament. Note: the author foreign key column in `posts` is `user_id` (not `author_id`).
   - Commit and push any new `public/images/posts/<slug>.*` thumbnails to `main` so GitHub Actions deploys them, run `php artisan optimize:clear` on production over SSH after DB updates, and **update [.agents/MEMORY.md](file:///Users/deepakbagada/triqflow/.agents/skills/../MEMORY.md)** with the new live/scheduled entry.
3. **Live Endpoint Verification (`https://triqflow.com`)**
   - Confirm HTTP `200` on `https://triqflow.com/{section}/{slug}` (or `/p/{slug}`) for published posts, and HTTP `404` for future scheduled posts.
   - Confirm HTTP `200` on the cover image (`https://triqflow.com/images/posts/{slug}.*`) and HTTP `200` (`Content-Type: image/png`) on `/og/post/{slug}.png` (or `/og/listing/{slug}.png`).
   - Confirm the canonical URL appears in `/sitemap.xml`, `/feed.xml`, and `/llms.txt` (and future scheduled posts do not).
4. **Push for Fresh Indexing**
   - Submit the newly published canonical URL via Google Search Console URL Inspection / Indexing API (and Bing IndexNow if configured).
   - Recirculate from at least 1 related existing article or listing so Googlebot discovers the internal link on its next crawl.
5. **Post-Index Audit (7–14 days)**
   - Check GSC coverage: confirm `Indexed` (not `Discovered - currently not indexed` or `Crawled - currently not indexed`). If stuck unindexed, expand original benchmarks, add unique comparison tables, and strengthen internal links.

---

## 8. Zero-to-Scale Content Schedule & GSC Non-Indexation Prevention Plan

Never bulk-dump dozens of new URLs at once — sudden velocity spikes on a new domain trigger **`Discovered - currently not indexed`** and waste crawl budget. Publishing thin or generic copy triggers **`Crawled - currently not indexed`**. Scale publishing velocity strictly in step with verified GSC indexation:

### Phase 0 — Core Hub Indexing First (Days 1–5 | 0 New Articles)
- **Goal:** Establish domain crawl trust on permanent architecture before publishing new articles.
- **Actions:**
  - Verify `200 OK` and clean canonicals on core hubs: `/`, `/ai-news`, `/ai-agents`, `/automation`, `/developer-tools`, `/tutorials`, `/research`, `/resources`, `/authors`, `/about`, `/submit`.
  - Submit `https://triqflow.com/sitemap.xml` in Google Search Console and inspect core hubs via URL Inspection.
- **Gate to Phase 1:** Core hubs are `Indexed` in GSC with zero `5xx`, soft-404, or redirect-chain errors.

### Phase 1 — Crawl Trust Baseline (Weeks 1–2 | Max 1 New URL/day, 3–4/week)
- **Goal:** Prove consistent 1,500+ word high-E-E-A-T quality to Googlebot one-by-one.
- **Velocity:** **3–4 flagship articles/week** + **1–2 listing additions/week** (published sequentially, never in a batch).
- **Seed Priority:** Publish 1 flagship piece per core pillar (`/ai-agents/what-is-harness-engineering`, `/automation/n8n-ai-automation-workflows`, `/developer-tools/best-mcp-servers`, `/tutorials/build-ai-agent-with-langgraph`, `/research/agent-reliability-and-error-budgets`).
- **Gate to Phase 2:** At least **85% of Phase 1 URLs** are `Indexed` within 14 days of publish, `< 200ms` average GSC Crawl Stats response time, and zero `Discovered - currently not indexed` backlog.

### Phase 2 — Pillar Cluster Expansion (Weeks 3–6 | 1 New URL/day, 5–7/week)
- **Velocity:** **1 article/day (5–7/week)** + **2 listing updates/week**, following the target pillar mix (`ai-agents` 25%, `automation` 25%, `ai-news` 20%, `developer-tools` 15%, `research` 15%).
- **Cluster Rule:** Every new article must include **3–5 contextual internal links** (parent section + 1–2 sibling articles + `/resources` or `/p/{listing}` + `/authors/{slug}`), keeping every page `<= 2` clicks from `/`.
- **Gate to Phase 3:** `>= 90%` indexation rate across all submitted URLs.

### Phase 3 — Sustainable Scale (Day 60+ | Max 2 New URLs/day, 10–14/week)
- **Velocity:** **Max 2 pieces/day (10–14/week)** published sequentially.
- **1:3 Refresh-to-New Ratio:** For every **3 new** articles, materially upgrade **1 existing** article or listing (new benchmarks, updated pricing/code, and an honest `last_reviewed_at`).

### GSC Non-Indexation Prevention & Recovery Matrix

| GSC Status | Root Cause | Prevention & Immediate Fix |
|---|---|---|
| **`Discovered - currently not indexed`** | Too many URLs or non-canonical filter URLs (`/market?category=*`) in `sitemap.xml`, or weak internal links from `/` & section hubs. | Enforce Phase 0–3 velocity caps; exclude `/market?category=*` and `/contact` from `sitemap.xml`; add `noindex, follow` on filtered/paginated views; link latest 8 dispatches from `/`; keep `/submit` entries in `pending_review`. |
| **`Crawled - currently not indexed`** | Thin copy, generic AI phrasing, keyword cannibalization, or lack of unique value vs. SERPs. | Enforce **at least 1,500 words (1,500–1,800)**, 1+ comparison table, 1+ runnable code/JSON block, 2–4 primary `sources`, and Deepak Bagada E-E-A-T depth. If stuck `> 21 days`, upgrade with original data or `301`-consolidate into a stronger pillar guide. |
| **`Duplicate, Google chose different canonical than user`** | `www` host serving `200 OK`, overlapping directory grids (`/resources` vs `/free-directory`), duplicated `$featured` card on 1-post hubs, or thin utility pages (`/about`, `/newsletter`). | Enforce `301` `www` -> apex redirect in `public/.htaccess`; keep `/resources` focused on attachments & runbooks; exclude `$featured` from `$posts` on section hubs; enrich `/about` and `/newsletter` with unique E-E-A-T copy, archive links, and JSON-LD. |

### Emergency Brake Rule (Zero-Index-Loss Guardrail)
If GSC shows a sudden drop in indexed pages or a spike in `Crawled - currently not indexed` / `Discovered - currently not indexed`:
1. **Pause all new URL publishing for 7 days** (improve existing pages only).
2. Audit recent URLs for thin copy, keyword cannibalization, or missing internal links.
3. Strengthen internal links from `/`, section hubs, and top-performing articles to unindexed pages.
4. Upgrade or `301`-consolidate any URL stuck unindexed `> 21 days`; resume Phase 1 cadence only after indexation recovers above `85%`.
