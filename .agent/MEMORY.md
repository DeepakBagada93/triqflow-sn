# TriqFlow Content & Digital Product Memory + Calendar Log

> **Mandatory Pre-Flight Rule:** Both `.agent/skills/triqflow-content-engine/SKILL.md` and `.agent/skills/triqflow-digital-product-studio/SKILL.md` MUST read this file **and** query the live production MySQL (`u775719140_triqflow` over SSH) before selecting any new topic, keyword, or product slug.
> - **Zero Duplicates:** Never repeat a slug, primary keyword, or core angle already listed below or in live `posts` / `listings`.
> - **Unified Crawl & Indexing Budget:** Count **both** `Post` (`/{section}/{slug}`) and `Listing` (`/p/{slug}`) URLs when checking daily/weekly `sitemap.xml` velocity.
>   - **Phase 1 (Current Baseline):** Max **1 new article/day** (`3–4/week`) + **1–2 free products/week** (spaced by `published_at` on the server—never bulk-dump URLs at once).
>   - **Phase 2 (Weeks 3–6):** `1 article/day` (`5–7/week`) + `2 product updates/week`.
>   - **Phase 3 (Day 60+):** Max `2 new URLs/day` (`10–14/week`) with `1:3` refresh-to-new ratio.

---

## Active Calendar Plan & Published/Scheduled Log (Live DB: `u775719140_triqflow`)

### Editorial Articles (`posts`)
| ID | Date (UTC) | Date (IST) | Pillar / Section | Slug | Primary Keyword / Angle | Status |
|---|---|---|---|---|---|---|
| 2 | `2026-12-04 13:43:02` | `2026-12-04 19:13:02` | `ai-agents` | `what-is-harness-engineering` | Harness engineering & agent execution loops | Live |
| 1 | `2026-12-04 14:43:02` | `2026-12-04 20:13:02` | `automation` | `n8n-ai-automation-workflows` | n8n AI automation guardrails & blueprints | Live |
| 3 | `2026-12-06 03:30:00` | `2026-12-06 09:00:00` | `developer-tools` | `best-mcp-servers` | Best MCP servers for AI coding & automation | Live |
| 4 | `2026-12-08 03:30:00` | `2026-12-08 09:00:00` | `tutorials` | `build-ai-agent-with-langgraph` | LangGraph AI agent with Postgres checkpoints | Live |
| 5 | `2026-12-09 18:13:53` | `2026-12-09 23:43:53` | `research` | `agent-reliability-and-error-budgets` | AI agent reliability, error budgets & two-tier SLOs | Live |
| 7 | `2026-12-10 03:30:00` | `2026-12-10 09:00:00` | `ai-agents` | `openai-agents-sdk-vs-claude-agent-sdk` | OpenAI Agents SDK vs Claude Agent SDK comparison | Live |
| 8 | `2026-12-11 03:30:00` | `2026-12-11 09:00:00` | `developer-tools` | `openrouter-vs-groq-vs-cerebras` | OpenRouter vs Groq vs Cerebras inference API guide | Live |
| 6 | `2026-12-12 03:30:00` | `2026-12-12 09:00:00` | `ai-news` | `gemini-4-live-gpt6-cyber-anthropic-pause` | Gemini 4 Live, GPT-6 cyber tests & Anthropic pause | Live |
| 9 | `2026-12-17 03:30:00` | `2026-12-17 09:00:00` | `automation` | `n8n-v3-ai-agent-channels-hitl-approvals` | n8n v3 AI agent channels, HITL approvals & governance | Live |
| 10 | `2026-12-18 03:30:00` | `2026-12-18 09:00:00` | `ai-agents` | `workload-authorization-grant-wag-agent-security` | Workload Authorization Grant (WAG) OAuth security | Live |
| 11 | `2026-12-19 03:30:00` | `2026-12-19 09:00:00` | `developer-tools` | `mcp-streamable-http-oauth-guide` | MCP 2026-07-28 stateless Streamable HTTP & OAuth 2.1 | Live |
| 12 | `2026-12-20 03:30:00` | `2026-12-20 09:00:00` | `ai-news` | `google-gemini-enterprise-agent-minis-cross-model` | Google Gemini agent, Minis & cross-model governance | Live |
| 13 | `2026-12-21 03:30:00` | `2026-12-21 09:00:00` | `research` | `langgraph-vs-crewai-production-benchmarks` | LangGraph StateGraphs vs CrewAI Flows in production | Live |
| 14 | `2026-12-22 03:30:00` | `2026-12-22 09:00:00` | `tutorials` | `build-readonly-github-triage-mcp-server` | Read-only GitHub triage MCP server in TypeScript | Scheduled (Server) |
| 15 | `2026-12-23 03:30:00` | `2026-12-23 09:00:00` | `automation` | `zapier-next-gen-zaps-vs-n8n-v3-vs-make` | Zapier Next Gen Zaps vs n8n v3 vs Make comparison | Scheduled (Server) |
| 16 | `2026-12-24 03:30:00` | `2026-12-24 09:00:00` | `ai-agents` | `terminal-bench-coding-agent-evals-beyond-swebench` | Terminal-Bench 4.1 & coding agent evals beyond SWE-bench | Scheduled (Server) |

### Digital Products (`listings`)
| ID | Date (UTC) | Date (IST) | Category | Slug | Core Deliverable | Status |
|---|---|---|---|---|---|---|
| 1 | `NULL` (2026-12-04) | `2026-12-04` | `n8n-workflows` | `n8n-webhook-dlq-starter-kit` | n8n webhook idempotency & DLQ starter kit | Live |
| 2 | `2026-12-09 17:28:27` | `2026-12-09 22:58:27` | `claude-rules` | `claude-code-security-hooks-pack` | Claude Code `PreToolUse` security hooks & `CLAUDE.md` | Live |
| 3 | `2026-12-09 17:45:00` | `2026-12-09 23:15:00` | `mcp-servers` | `mcp-postgres-readonly-server` | Scoped read-only Postgres TypeScript MCP server | Live |
| 4 | `2026-12-09 18:15:00` | `2026-12-09 23:45:00` | `ai-agent-packs` | `langgraph-hitl-checkpoint-starter` | LangGraph HITL `interrupt()` & Postgres checkpointer | Live |
| 5 | `2026-12-14 05:30:00` | `2026-12-14 11:00:00` | `make-scenarios` | `make-ai-lead-router-scenario` | Make.com AI lead qualification & Slack/HubSpot router | Live |
| 6 | `2026-12-14 13:00:00` | `2026-12-14 18:30:00` | `cursor-skillmd` | `cursor-laravel-strict-rules-pack` | Cursor strict Laravel 12 & PHP 8.4 `.mdc` + `SKILL.md` pack | Live |
| 7 | `2026-12-15 04:30:00` | `2026-12-15 10:00:00` | `multi-agent-packs` | `crewai-research-brief-swarm` | CrewAI 3-agent competitor research & Pydantic brief pack | Live |
| 8 | `2026-12-15 11:30:00` | `2026-12-15 17:00:00` | `mcp-servers` | `mcp-github-triage-server` | Read-only TypeScript GitHub issue triage & PR MCP server | Live |
| 9 | `2026-12-16 04:00:00` | `2026-12-16 09:30:00` | `n8n-workflows` | `n8n-stripe-dunning-recovery-kit` | n8n Stripe failed-payment dunning & Postgres idempotency kit | Live |
| 10 | `2026-12-23 04:30:00` | `2026-12-23 10:00:00` | `n8n-workflows` | `n8n-v3-hitl-approval-proxy-kit` | n8n v3 AI agent HITL approval proxy & Postgres idempotency kit | Scheduled (Server) |
| 11 | `2026-12-25 04:30:00` | `2026-12-25 10:00:00` | `mcp-servers` | `mcp-oauth21-stateless-starter` | Stateless MCP 2026-07-28 Streamable HTTP & OAuth 2.1 starter | Scheduled (Server) |
| 12 | `2026-12-26 04:30:00` | `2026-12-26 10:00:00` | `claude-rules` | `claude-code-pr-discipline-skills-pack` | Claude Code minimal-diff, verify-before-done, PR-review `SKILL.md` + `diff-audit.sh` | Scheduled (Server) |
| 13 | `2026-12-28 04:30:00` | `2026-12-28 10:00:00` | `make-scenarios` | `make-ai-support-triage-hitl-scenario` | Make.com credit-safe AI support ticket triage & Slack HITL draft blueprint | Scheduled (Server) |
| 14 | `2026-12-30 04:30:00` | `2026-12-30 10:00:00` | `cursor-skillmd` | `cursor-agent-eval-harness-skill-pack` | Zero-dependency Python coding-agent eval harness, Cursor `.mdc` + `SKILL.md` | Scheduled (Server) |

---

## Rejected / Deferred Topics & Deduplication Notes
- Do not write another generic "LangGraph Postgres checkpoint" tutorial (`#4`) or another "n8n DLQ" starter (`#1`).
- Next open **editorial** slots (Phase 1/2 — 1 URL/day max): `2026-12-25+` (recommended pillars: `developer-tools`, `ai-news`, or `research`).
- Next open **product** slot: `2027-01-01+` (Phase 1/2 cap: max 1–2 new listings/week).
