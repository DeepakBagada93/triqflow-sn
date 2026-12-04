@php
    $navigation = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'AI News', 'href' => route('sections.show', 'ai-news'), 'active' => request()->is('ai-news*')],
        ['label' => 'AI Agents', 'href' => route('sections.show', 'ai-agents'), 'active' => request()->is('ai-agents*')],
        ['label' => 'Automation', 'href' => route('sections.show', 'automation'), 'active' => request()->is('automation*')],
        ['label' => 'Developer Tools', 'href' => route('sections.show', 'developer-tools'), 'active' => request()->is('developer-tools*')],
        ['label' => 'Tutorials', 'href' => route('sections.show', 'tutorials'), 'active' => request()->is('tutorials*')],
        ['label' => 'Research', 'href' => route('sections.show', 'research'), 'active' => request()->is('research*')],
        ['label' => 'About', 'href' => route('pages.about'), 'active' => request()->routeIs('pages.about', 'pages.standards')],
    ];

    $trendingLinks = [
        ['label' => 'AI Agents', 'href' => route('sections.show', 'ai-agents')],
        ['label' => 'n8n Automation', 'href' => route('sections.show', 'automation')],
        ['label' => 'MCP Servers', 'href' => route('sections.show', 'developer-tools')],
        ['label' => 'Tutorials', 'href' => route('sections.show', 'tutorials')],
        ['label' => 'Benchmarks & Research', 'href' => route('sections.show', 'research')],
        ['label' => 'Resources Hub', 'href' => route('pages.resources')],
    ];
@endphp

{{-- Utility bar --}}
<div class="bg-ink text-paper">
    <div class="shell flex items-center justify-between gap-4 py-2.5 text-[10px] font-semibold uppercase tracking-[0.18em]">
        <time datetime="{{ now()->toDateString() }}" class="hidden text-paper/70 sm:block">{{ now()->format('l, F j, Y') }}</time>

        <p class="hidden text-paper/60 sm:block">Discover &middot; Build &middot; Automate</p>

        <div class="ml-auto flex items-center gap-4 whitespace-nowrap sm:ml-0">
            <button type="button" data-palette-open class="flex items-center gap-2 text-paper/85 transition hover:text-white sm:hidden">
                <svg width="12" height="12" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.6"/><path d="m13.5 13.5 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <span>Search</span>
            </button>

            <a href="{{ route('pages.resources') }}" class="hidden text-paper/85 transition hover:text-white md:inline">
                Resources
            </a>

            <a href="{{ route('pages.saved') }}" class="flex items-center gap-1.5 text-paper/85 transition hover:text-white">
                Saved <span data-saved-count hidden>0</span>
            </a>

            @auth
                <a href="{{ route('orders.index') }}" class="flex items-center gap-1.5 text-paper transition hover:text-white">
                    My orders
                    <span aria-hidden="true">&rarr;</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-1.5 text-paper transition hover:text-white">
                    Sign in
                    <span aria-hidden="true">&rarr;</span>
                </a>
            @endauth
        </div>
    </div>
</div>

{{-- Masthead --}}
<header class="shell">
    <div class="grid grid-cols-1 items-center gap-4 border-b border-rule py-6 text-center lg:grid-cols-[1fr_auto_1fr] lg:py-9">
        <p class="hidden text-left kicker text-muted lg:block">Global AI Intelligence &amp; Engineering</p>

        <a href="{{ route('home') }}" class="group inline-flex items-center justify-center gap-2.5 justify-self-center font-display text-4xl leading-none tracking-[-0.03em] sm:gap-3.5 sm:text-6xl lg:text-7xl" aria-label="TriqFlow home">
            <svg class="brand-mark size-8 shrink-0 transition-transform duration-300 group-hover:scale-105 sm:size-10 lg:size-12" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                <rect width="64" height="64" rx="12" fill="#171412"/>
                <rect x="3" y="3" width="58" height="58" rx="9" stroke="#F7F3EC" stroke-opacity="0.16" stroke-width="1.5"/>
                <path d="M18 22H46M32 22V44" stroke="#F7F3EC" stroke-width="3.5" stroke-linecap="round"/>
                <path class="brand-flow" d="M18 22L32 44L46 22" stroke="#B93C22" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="18" cy="22" r="4" fill="#F7F3EC"/>
                <circle cx="46" cy="22" r="4" fill="#F7F3EC"/>
                <circle class="brand-node-pulse" cx="32" cy="44" r="4.5" fill="#B93C22"/>
            </svg>
            <span>TriqFlow<span class="text-accent">.</span></span>
        </a>

        <p class="hidden text-right kicker text-muted lg:block">Discover &middot; Build &middot; Automate</p>
    </div>

    <p class="border-b border-rule py-3 text-center font-display text-lg italic text-ink-soft">
        Discover. Build. Automate. &mdash; Connecting AI intelligence with practical engineering.
    </p>
</header>

{{-- Sticky navigation --}}
<div class="sticky top-0 z-40 border-b border-rule bg-paper/92 backdrop-blur-md">
    <div class="shell flex items-center gap-6">
        <nav aria-label="Sections" class="nav-fade no-scrollbar -mx-5 flex min-w-0 flex-1 items-center gap-6 overflow-x-auto px-5 py-3.5 lg:mx-0 lg:px-0">
            @foreach ($navigation as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'shrink-0 text-[11px] font-semibold uppercase tracking-[0.18em] transition hover:text-accent',
                        'text-accent' => $item['active'],
                        'text-ink-soft' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <a href="{{ route('pages.newsletter') }}" class="shrink-0 text-[11px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:text-accent sm:hidden">
                Newsletter
            </a>
        </nav>

        <div class="hidden shrink-0 items-center gap-3 sm:flex">
            <button type="button" data-palette-open class="flex items-center gap-2 border border-rule px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-soft transition hover:border-ink hover:text-ink">
                <svg width="12" height="12" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.6"/><path d="m13.5 13.5 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                Search
            </button>

            <a href="{{ route('pages.newsletter') }}" class="bg-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                Newsletter
            </a>
        </div>
    </div>

    {{-- Trending SEO strip --}}
    <div class="border-t border-rule/70 bg-paper-deep/70">
        <div class="shell flex items-center gap-4 py-2 text-[10px] font-semibold uppercase tracking-[0.16em]">
            <span class="shrink-0 text-accent">Pillars</span>
            <nav aria-label="Trending topics" class="no-scrollbar flex min-w-0 flex-1 items-center gap-4 overflow-x-auto whitespace-nowrap text-muted">
                @foreach ($trendingLinks as $trend)
                    <a href="{{ $trend['href'] }}" class="shrink-0 transition hover:text-ink">
                        {{ $trend['label'] }}
                    </a>
                    @if (! $loop->last)
                        <span class="text-rule" aria-hidden="true">&middot;</span>
                    @endif
                @endforeach
            </nav>
            <a href="{{ route('authors.index') }}" class="hidden shrink-0 text-muted transition hover:text-ink md:inline">
                Authors
            </a>
        </div>
    </div>
</div>
