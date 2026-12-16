@extends('layouts.app')

@section('title', $meta['title'].' — TriqFlow')
@section('meta_description', $meta['deck'])
@if (request()->hasAny(['q', 'category', 'tech', 'type', 'sort', 'page']))
    @section('robots', 'noindex, follow')
@endif
@section('canonical', match ($surface) {
    'mcp' => route('sections.show', 'developer-tools'),
    'agents' => route('sections.show', 'ai-agents'),
    'skills' => route('market.skills'),
    'directory' => route('market.directory'),
    default => route('sections.show', 'automation'),
})

@php
    $current = array_diff_key(request()->query(), ['page' => null]);
    $withQuery = fn (array $overrides): string => url()->current().'?'.http_build_query(array_filter(array_merge($current, $overrides), fn ($value) => $value !== null && $value !== ''));
    $isActive = fn (string $key, string $value): bool => (string) request()->string($key) === $value;
@endphp

@section('schema')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $meta['title'],
            'description' => $meta['deck'],
            'url' => url()->current(),
            'isPartOf' => ['@type' => 'WebSite', 'name' => 'TriqFlow', 'url' => route('home')],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')

    <header class="border-b border-rule bg-paper-deep">
        <div class="shell py-10 lg:py-14">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">
                <a href="{{ route('home') }}" class="transition hover:text-ink">Home</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink">{{ $meta['kicker'] }}</span>
            </nav>

            <div class="mt-6 grid gap-8 lg:grid-cols-[1.6fr_1fr] lg:items-end">
                <div class="min-w-0">
                    <p class="kicker text-accent">{{ $meta['kicker'] }}</p>
                    <h1 class="mt-3 max-w-3xl font-display text-[2.5rem] leading-[0.98] tracking-[-0.02em] sm:text-5xl lg:text-6xl">
                        {{ $meta['title'] }}
                    </h1>
                </div>

                <p class="max-w-md text-sm leading-relaxed text-ink-soft lg:justify-self-end">
                    {{ $meta['deck'] }}
                </p>
            </div>

            <dl class="mt-8 grid grid-cols-2 gap-px border border-rule bg-rule sm:grid-cols-4">
                @foreach ([
                    ['label' => 'In this section', 'value' => number_format($listings->total())],
                    ['label' => 'Curated total', 'value' => number_format(\App\Models\Listing::published()->count())],
                    ['label' => 'Categories', 'value' => number_format($categories->count())],
                    ['label' => 'Upvotes cast', 'value' => number_format((int) \App\Models\Listing::published()->sum('upvotes_count'))],
                ] as $stat)
                    <div class="bg-paper px-4 py-4">
                        <dt class="kicker text-muted">{{ $stat['label'] }}</dt>
                        <dd class="mt-1 font-display text-2xl leading-none tabular-nums">{{ $stat['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </header>

    {{-- Filters --}}
    <section class="z-30 border-b border-rule bg-paper/95 backdrop-blur-md sm:sticky sm:top-[53px]" aria-label="Filter the catalogue">
        <div class="shell py-3">
            <form method="GET" action="{{ url()->current() }}" class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center sm:gap-3">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if (request('tech'))
                    <input type="hidden" name="tech" value="{{ request('tech') }}">
                @endif

                <label for="catalogue-q" class="sr-only">Search this section</label>
                <div class="flex min-w-0 flex-1 items-center gap-2 border border-rule bg-white px-3 py-2">
                    <svg width="13" height="13" viewBox="0 0 20 20" fill="none" class="shrink-0 text-muted" aria-hidden="true">
                        <circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.6"/>
                        <path d="m13.5 13.5 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                    <input
                        id="catalogue-q"
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        data-instant-filter
                        placeholder="Filter titles, stacks, jobs to be done…"
                        class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm text-ink placeholder:text-muted focus:outline-none focus:ring-0"
                    >
                    <button type="button" data-instant-clear class="shrink-0 text-[9px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:text-ink">
                        Reset
                    </button>
                </div>

                <div class="flex items-center gap-2 sm:contents">
                    <label for="catalogue-sort" class="sr-only">Sort listings</label>
                    <select id="catalogue-sort" name="sort" data-autosubmit class="min-w-0 flex-1 border border-rule bg-white px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-soft focus:border-ink focus:outline-none sm:flex-none">
                        @foreach (['latest' => 'Newest first', 'popular' => 'Most upvoted', 'installed' => 'Most installed', 'price-low' => 'Price: low to high', 'price-high' => 'Price: high to low'] as $value => $label)
                            <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="shrink-0 bg-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Apply
                    </button>
                </div>
            </form>

            <div class="nav-fade no-scrollbar mt-3 flex items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ $withQuery(['category' => null]) }}" @class(['chip', 'is-active' => ! request('category')])>All categories</a>

                @foreach ($categories as $category)
                    <a href="{{ $withQuery(['category' => $category->slug]) }}" @class(['chip', 'is-active' => $isActive('category', $category->slug)])>
                        {{ $category->name }}
                        <span class="text-[9px] opacity-60">{{ $category->listings_count }}</span>
                    </a>
                @endforeach

                <span class="mx-1 h-5 w-px shrink-0 bg-rule" aria-hidden="true"></span>

                <a href="{{ $withQuery(['type' => null]) }}" @class(['chip', 'is-active' => ! request('type')])>Any price</a>
                <a href="{{ $withQuery(['type' => 'free']) }}" @class(['chip', 'is-active' => $isActive('type', 'free')])>Free</a>
                <a href="{{ $withQuery(['type' => 'paid']) }}" @class(['chip', 'is-active' => $isActive('type', 'paid')])>Paid</a>
            </div>
        </div>
    </section>

    {{-- Results --}}
    <section class="shell py-10 lg:py-14" data-catalogue>
        <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-rule pb-3">
            <p class="text-[11px] uppercase tracking-[0.16em] text-muted" data-filter-count>
                {{ $listings->total() }} {{ \Illuminate\Support\Str::plural('listing', $listings->total()) }}
            </p>

            @if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['tech'] !== '' || $filters['type'] !== '')
                <a href="{{ url()->current() }}" class="text-[10px] font-semibold uppercase tracking-[0.14em] text-accent transition hover:text-ink">
                    Clear all filters &times;
                </a>
            @endif
        </div>

        @if ($listings->isEmpty())
            <div class="mt-10 border border-rule bg-paper-deep px-6 py-16 text-center">
                <p class="kicker text-accent">Nothing here yet</p>
                <h2 class="mt-3 font-display text-4xl leading-none">No listing matches that combination.</h2>
                <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed text-ink-soft">
                    The desk only publishes what it has actually run. Try a broader filter, or tell us what you were looking for.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ url()->current() }}" class="bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Reset filters
                    </a>
                    <a href="mailto:hello@triqflow.com?subject=Listing%20request" class="border border-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:bg-ink hover:text-paper">
                        Request a listing
                    </a>
                </div>
            </div>
        @else
            <div class="mt-8 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($listings as $listing)
                    <x-listing-card :listing="$listing" />
                @endforeach
            </div>

            <div hidden class="mt-10 border border-dashed border-rule px-6 py-12 text-center" data-filter-empty>
                <p class="font-display text-2xl">Nothing on this page matches &ldquo;that&rdquo;.</p>
                <p class="mt-2 text-sm text-muted">Reset the field, or use Apply to search the whole catalogue.</p>
            </div>

            <div class="mt-12 border-t border-rule pt-6">
                {{ $listings->links() }}
            </div>
        @endif

        @if ($surface === 'skills')
            <div class="mt-14 grid gap-8 border-t border-rule pt-10 lg:grid-cols-2">
                <div>
                    <p class="kicker text-accent">How Skills &amp; Rules Are Verified</p>
                    <h2 class="mt-2 font-display text-3xl leading-tight">Tested on real Laravel, Next.js &amp; Python repositories</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                        Every Claude Code rule, Cursor <code class="font-mono text-xs">SKILL.md</code>, and security hook in this shelf is audited against active codebases for deterministic behaviour, zero credential leakage, and minimal token overhead.
                    </p>
                </div>
                <div class="border border-rule bg-paper-deep p-6 text-sm text-ink-soft">
                    <p class="kicker text-ink">Installation Checklist</p>
                    <ul class="mt-3 space-y-2">
                        <li>&bull; Review the allowed tool scopes and read-only guardrails before enabling hooks.</li>
                        <li>&bull; Pin project-level rules in <code class="font-mono text-xs">.agents/skills/</code> or <code class="font-mono text-xs">CLAUDE.md</code> rather than global overrides.</li>
                        <li>&bull; Pair coding rules with our <a href="{{ route('sections.show', 'developer-tools') }}" class="underline hover:text-accent">Developer Tools benchmarks</a>.</li>
                    </ul>
                </div>
            </div>
        @elseif ($surface === 'directory')
            <div class="mt-14 grid gap-8 border-t border-rule pt-10 lg:grid-cols-2">
                <div>
                    <p class="kicker text-accent">Open Directory Standard</p>
                    <h2 class="mt-2 font-display text-3xl leading-tight">Self-hostable workflows &amp; MCP servers with zero paywall</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                        Every free-directory listing ships with an explicit setup guide, environment variable manifest, failure-mode notes, and honest unit-economics so engineering teams can deploy without vendor lock-in.
                    </p>
                </div>
                <div class="border border-rule bg-paper-deep p-6 text-sm text-ink-soft">
                    <p class="kicker text-ink">Explore Related Surfaces</p>
                    <ul class="mt-3 space-y-2">
                        <li>&bull; Looking for downloadable article blueprints? Visit the <a href="{{ route('pages.resources') }}" class="underline hover:text-accent">Resources Hub</a>.</li>
                        <li>&bull; Want IDE-specific agent instructions? Browse <a href="{{ route('market.skills') }}" class="underline hover:text-accent">Skills &amp; Rules</a>.</li>
                        <li>&bull; Built an open-source MCP server or n8n kit? <a href="{{ route('submissions.create') }}" class="underline hover:text-accent">Submit it for review</a>.</li>
                    </ul>
                </div>
            </div>
        @endif
    </section>

    {{-- Scroll-triggered subscribe --}}
    <section hidden data-scroll-capture class="border-t border-rule bg-accent text-white">
        <div class="shell flex flex-col gap-6 py-10 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="kicker text-white/70">Still reading?</p>
                <h2 class="mt-2 max-w-lg font-display text-3xl leading-[1.05]">The briefing covers what we add next.</h2>
            </div>

            <form method="POST" action="{{ route('newsletter.store') }}" class="flex w-full max-w-md flex-col gap-2 sm:flex-row">
                @csrf
                <input type="hidden" name="source" value="catalogue">
                <label for="catalogue-email" class="sr-only">Email address</label>
                <input id="catalogue-email" type="email" name="email" required placeholder="you@company.com"
                    class="min-w-0 flex-1 border border-white/40 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-white/55 focus:border-white focus:outline-none">
                <button type="submit" class="bg-white px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:bg-paper">
                    Subscribe
                </button>
            </form>
        </div>
    </section>

@endsection
