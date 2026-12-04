# TriqFlow — Pending Work (Successor to dailyaiworld.com)

> Status snapshot: Tue Dec 01 2026. All migrations applied, `pint` clean, `php artisan test --compact` 10/10 pass (64 assertions), Vite build 93.31 KB CSS / 15.74 KB JS.

## P1 — Must-do before retiring dailyaiworld.com

- [x] **Buyer auth + checkout.** `AuthController` (`/register`, `/login`, `/logout`), `OrderController` (`/checkout/{listing}`, signed `/orders/{order}/confirmation`, `/orders`, `/orders/items/{orderItem}/download`), and `add_buyer_details_to_orders_table` migration wired and tested.
- [x] **OG image cards.** `OgImageController` (`/og/listing/{listing}.png`, `/og/post/{post}.png`) generates 1200×630 PNG cards and is verified in feature tests.
- [x] **Sponsored-teardown workflow.** `Sponsor` model, `SponsorController` (`POST /sponsor`), `create_sponsors_table` migration, and Filament `SponsorResource` registered in `AdminPanelProvider`.
- [x] **Newsletter send pipeline.** `NewsletterController` double-opt-in (`/newsletter/confirm/{token}`) and unsubscribe (`/newsletter/unsubscribe/{token}`) with `NewsletterConfirmMail` and `add_tokens_to_newsletter_subscribers_table` migration.
- [x] **`pages/saved.blade.php` cleanup.** Single `[data-history-list]` container owned by `saves.js`.

## P2 — Polish / correctness

- [x] **Filament `PostResource` smoke test.** Covered by `FilamentSmokeTest` (admin routes + `/news/{slug}` render).
- [x] **Listing `show()` dispatch rail.** Verified with `cold-outreach-autopilot-n8n` and linked post in `MarketplaceFlowsTest`.
- [x] **Recently-viewed on `/saved`.** `renderHistory()` wired in `saves.js` on `tf:store`.
- [x] **Cover word fallback.** Generic list excludes `n8n/make/mcp/claude/cursor/markdown/php` in `components/cover.blade.php`.
- [x] **Keyboard nav.** Palette `↑↓`/`Enter` and modal focus handling wired in `palette.js`.
- [x] **`prefers-reduced-motion` for tray.** `.tray-enter` guarded under `@media (prefers-reduced-motion: reduce)` in `resources/css/app.css`.
- [x] **`/sell` landing page.** `PageController@sell` and `resources/views/pages/sell.blade.php` live at `/sell`.

## P3 — Growth / AEO (out-execute dailyaiworld.com)

- [x] **Real curation signals on cards.** `listing-card.blade.php` renders verification date/author signals.
- [x] **Cost-per-task on paid listings.** `cost_per_run` migration, Filament field, and `listings/show.blade.php` display verified.
- [x] **RSS includes listing updates.** `PageController@feed` merges published posts and listings on `/feed.xml`.
- [x] **`llms.txt` freshness.** `Last-Modified` header returned on `/llms.txt`.
- [x] **Search highlighting.** `/search` and `palette.js` highlight matched terms with `<mark>`.
- [x] **Saved-page export.** Export MD / Export CSV buttons wired in `saved.blade.php` and `saves.js`.
- [x] **Cross-tab compare sync.** `storage` event listener wired in `resources/js/modules/store.js`.
- [x] **Privacy-friendly analytics.** `config('services.analytics.script_url')` script hook in `resources/views/layouts/app.blade.php`.

## P4 — Content

- [x] Six launch dispatches (n8n checklist, cold-outreach teardown, Groq-vs-OpenAI, MCP security, n8n-vs-Make, rejections).
- [x] **Per-listing editor notes.** `editor_notes` migration, Filament field, and `listings/show.blade.php` render verified.
- [ ] **Case studies.** One real before/after per top listing (needs user-provided numbers).
