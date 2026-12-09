---
name: triqflow-digital-product-studio
description: End-to-end digital product creation, ZIP packaging, CLI build/verification commands, and buyer usage tutorials for TriqFlow (AI Agents, n8n/Make Workflows, MCP Servers, Claude Rules, and Cursor SKILL.md packs). Activate when building, packaging, documenting, zipping, or publishing a sellable or free digital product for TriqFlow.
---

# TriqFlow Digital Product Studio (Create, ZIP, Command & Tutorial Engine)

Use this skill to build, verify, package into a clean `.zip` archive, and document **free launch digital products (Phase Now)** and **paid packs (Phase Future)** for TriqFlow (`triqflow.com`), including:
- **AI Agent & Multi-Agent Packs** (LangGraph, CrewAI, OpenAI Agents SDK, Claude/Cursor harnesses)
- **Automation Workflows** (n8n JSON blueprints, Make scenarios, webhook + DLQ pipelines)
- **Developer Tools & MCP Servers** (TypeScript/Python MCP servers with scoped permissions)
- **Agent Skills & Rules** (`.agents/skills/*/SKILL.md`, `CLAUDE.md`, `.cursor/rules/*.mdc`)

### Rollout Model: Free First -> Paid Later
1. **Current Phase (Free Skills, Workflows & Agents):** Default to `listing_type = 'free_directory'` (`price = 0`) to maximize developer adoption, organic traffic, backlinks, and `/newsletter` signups.
2. **Future Phase (Paid Packs):** Flip flagship or commercial packs to `listing_type = 'paid_product'` with INR (Razorpay/UPI) and USD (Stripe) pricing and 15-minute signed `.zip` delivery (`/download/{orderItem}`).

### Mandatory Pre-Flight: Memory, Calendar & Google Crawl/Indexing Budget
Before designing, building, or scheduling any digital product:
1. **Deduplication Check:** Read [.agents/MEMORY.md](file:///Users/deepakbagada/triqflow/.agents/MEMORY.md) **and** query live production MySQL (`u775719140_triqflow` over SSH: `ssh -i ~/.ssh/triqflow_hostinger_ed25519 -p 65002 u775719140@86.38.243.124`) for existing `listings` and `posts` (`slug`, `title`, `published_at`)—never repeat an existing product slug, core deliverable, or overlapping keyword.
2. **Unified Crawl & Indexing Budget Check:** Verify the calendar in [.agents/MEMORY.md](file:///Users/deepakbagada/triqflow/.agents/MEMORY.md) across **both** `posts` and `listings` so combined `sitemap.xml` additions never exceed the active Phase cap in [.agents/skills/triqflow-content-engine/SKILL.md](file:///Users/deepakbagada/triqflow/.agents/skills/triqflow-content-engine/SKILL.md) (Phase 1: max 1–2 new listings/week alongside 3–4 posts/week; never bulk-dump URLs).
3. **Live DB & Server-Side Scheduling Only (Zero Local DB):** Never create or stage listings in a local database. Upload `.zip` archives directly to `domains/triqflow.com/app/storage/app/private/products/<slug>.zip`, write `Listing` records directly to live MySQL (`u775719140_triqflow`), use `status = 'published'` with a future UTC `published_at` for server-side auto-publishing (`Listing::scopePublished()` / `isPublished()`), run `php artisan optimize:clear` on production, and **log the entry in [.agents/MEMORY.md](file:///Users/deepakbagada/triqflow/.agents/MEMORY.md)**.

---

## 1. Standard Digital Product Folder Structure

Every TriqFlow digital product must be built in a clean staging folder before zipping (never zip raw working directories containing `.env`, `.git`, `node_modules`, or `vendor`):

```text
<product-slug>/
├── README.md                 # Outcome, architecture diagram, prerequisites, support terms
├── SETUP.md                  # Copy-pasteable step-by-step installation & smoke-test tutorial
├── LICENSE.txt               # Commercial single-team / MIT / Apache license terms
├── .env.example              # Required environment variables (ZERO real secrets)
├── workflows/                # (For n8n/Make) Sanitized workflow .json exports
├── agent/                    # (For AI Agents/MCP) Source code, tool schemas, package.json / pyproject.toml
├── skills/                   # (For Skills/Rules) SKILL.md, CLAUDE.md, or .cursor/rules/*.mdc
└── scripts/
    └── smoke-test.sh         # 1-command verification script to confirm setup works
```

---

## 2. Build, Secret-Scan & ZIP Packaging Commands

Run these commands from the parent directory of `<product-slug>/` to validate, strip junk files, generate the `.zip`, and compute exact metadata (`file_size_kb` and `sha256`) for TriqFlow:

### Step 2.1 — Validate JSON Workflows & Check for Leaked Secrets
```bash
# 1. Validate all JSON files (n8n workflows, package.json, MCP configs)
find <product-slug> -name "*.json" -exec python3 -m json.tool {} /dev/null \;

# 2. Scan for accidental API keys, tokens, or real .env files
grep -rnE "(sk-[A-Za-z0-9]{20,}|ghp_[A-Za-z0-9]{20,}|rzp_live_|AIza[0-9A-Za-z_-]{35})" <product-slug>/ && echo "SECRET FOUND - ABORT" || echo "Clean"
find <product-slug> -name ".env" -not -name ".env.example"
```

### Step 2.2 — Create a Clean, Deterministic `.zip` Archive
```bash
# Build <product-slug>.zip excluding OS/git/dependency bloat
zip -r -X "<product-slug>.zip" "<product-slug>/" \
  -x "*/.git/*" "*/node_modules/*" "*/__pycache__/*" "*/.venv/*" "*/.DS_Store" "*/.env"

# Verify archive integrity and inspect contents
unzip -t "<product-slug>.zip"
unzip -l "<product-slug>.zip"

# Print exact file_size_kb and SHA-256 checksum for TriqFlow Listing metadata
python3 -c '
import os, hashlib
p = "<product-slug>.zip"
size_kb = max(1, round(os.path.getsize(p) / 1024))
sha = hashlib.sha256(open(p, "rb").read()).hexdigest()
print(f"file_size_kb={size_kb} | sha256={sha}")
'
```

### Step 2.3 — Stage for TriqFlow Delivery (Free Now / Signed Paid Later)
- **Free Phase (Current):** Host the verified `.zip` or repo link via `external_url` (or `storage/app/private/products/<product-slug>.zip`), set `listing_type = 'free_directory'` and `price = 0`, and surface it in `/resources`, `/skills-rules`, and `/free-directory`.
- **Paid Phase (Future):** Store paid `.zip` archives in private storage (`storage/app/private/products/<product-slug>.zip`) via Filament **ListingResource** (`/admin/listings`), set `listing_type = 'paid_product'`, and TriqFlow automatically serves them via 15-minute signed URLs (`/download/{orderItem}` -> `DownloadController@download`).

---

## 3. How to Use Each Digital Product Type (Buyer & Operator Tutorials)

Every product's `SETUP.md` and TriqFlow `setup_guide` must include the exact, copy-pasteable tutorial for its type:

### A. Using an AI Agent Pack (Python / Node / LangGraph)
```bash
# 1. Unzip and enter the product directory
unzip <product-slug>.zip && cd <product-slug>/agent

# 2. Copy environment template and add your API keys
cp ../.env.example .env

# 3. Install dependencies in an isolated environment
python3 -m venv .venv && source .venv/bin/activate
pip install -r requirements.txt
# (Or for Node/TypeScript: npm ci)

# 4. Run the included smoke test before production use
bash ../scripts/smoke-test.sh
```

### B. Using an n8n Automation Workflow (`.json`)
1. Open your n8n instance (`Workflows` -> `Add Workflow` -> `...` -> `Import from File`).
2. Select `workflows/<workflow-name>.json` from the unzipped archive.
3. Map credentials in each highlighted node (e.g., OpenAI/Groq API key, Slack Webhook, MySQL/Postgres).
4. **Before activating:** Run `Execute Workflow` with the sample payload in `workflows/sample-payload.json` and confirm the Error Trigger / Dead-Letter Queue node logs failures cleanly.

### C. Using Agent Skills (`SKILL.md`) & Rules (`CLAUDE.md` / `.cursor/rules`)
1. **For Claude Code / Antigravity / Codex:** Copy the skill folder into your project's `.agents/skills/<skill-name>/SKILL.md` (or global `~/.agents/skills/`).
2. **For Cursor:** Copy `.cursor/rules/*.mdc` into your repo's `.cursor/rules/` directory.
3. **Trigger & Verify:** Mention the skill domain in your prompt (e.g., *"Use the `<skill-name>` skill to..."*) and verify the agent runs the skill's built-in lint/test commands before finishing.

### D. Using an MCP Server (`stdio` or HTTP)
1. Build/install inside `agent/`: `npm ci && npm run build`.
2. Register in your IDE/client config (`claude_desktop_config.json`, `.cursor/mcp.json`, or Antigravity MCP config):
```json
{
  "mcpServers": {
    "<server-name>": {
      "command": "node",
      "args": ["/absolute/path/to/<product-slug>/agent/dist/index.js"],
      "env": {
        "API_TOKEN": "your-scoped-read-only-token"
      }
    }
  }
}
```
3. Restart the client and run a read-only tool call first to verify schema discovery and permissions.

---

## 4. TriqFlow Listing & Editorial Pairing Checklist

Before submitting via `/submit` or publishing in Filament (`/admin/listings`):
- **`tagline`**: Concrete 1-line outcome + stack (10–200 chars).
- **`description`**: Architecture, inputs/outputs, failure handling, and rate-limit behavior.
- **`setup_guide`**: Copy-pasteable CLI/import commands + smoke-test verification.
- **`editor_notes`**: Honest **"Who should NOT buy this"** constraints (minimum volume, required services, limitations).
- **`cost_per_run`**: Verifiable unit economics (e.g., `INR 0.40 / lead` or `$0.004 / run`).
- **`status`**: Public submissions via `/submit` enter `pending_review` until verified by an admin (`admin@triqflow.com` or `ceo@saasnext.in`).
- **Companion Tutorial/Teardown (`Post`):** Pair flagship products with a ~1,400-word `tutorial` (`/tutorials/{slug}`) or `teardown` (`/ai-agents/{slug}` or `/automation/{slug}`) linking `listing_id` and following [.agents/skills/triqflow-content-engine/SKILL.md](file:///Users/deepakbagada/triqflow/.agents/skills/triqflow-content-engine/SKILL.md).
