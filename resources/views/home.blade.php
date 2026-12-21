@extends('layouts.app')

@section('title', 'TriqFlow — Discover. Build. Automate.')
@section('meta_description', 'Global AI intelligence and automation engineering platform connecting AI knowledge with practical implementation for developers, technical founders, and automation teams.')

@section('content')

    {{-- Wire strip --}}
    <div class="border-b border-rule bg-ink text-paper">
        <div class="shell flex items-center gap-4 py-2.5">
            <span class="inline-flex shrink-0 items-center gap-1.5 bg-accent px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-white">
                <span class="size-1.5 rounded-full bg-white/90" aria-hidden="true"></span>
                Live
            </span>

            <div class="no-scrollbar min-w-0 flex-1 overflow-hidden">
                <div class="ticker text-[10px] font-semibold uppercase tracking-[0.16em] text-paper/75">
                    @foreach ($wire as $headline)
                        <a href="{{ route('sections.show', 'ai-news') }}" class="whitespace-nowrap transition hover:text-white">
                            {{ $headline }} <span class="mx-3 text-accent-soft" aria-hidden="true">&bull;</span>
                        </a>
                    @endforeach
                    @foreach ($wire as $headline)
                        <span class="whitespace-nowrap" aria-hidden="true">
                            {{ $headline }} <span class="mx-3 text-accent-soft">&bull;</span>
                        </span>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('sections.show', 'ai-news') }}" class="ml-auto hidden shrink-0 items-center gap-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:text-white sm:flex">
                AI News
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>

    {{-- Cover story + most popular --}}
    <section class="shell grid gap-10 py-10 lg:grid-cols-12 lg:gap-0 lg:py-14">
        <div class="min-w-0 lg:col-span-8 lg:pr-10">
            @if ($heroPost)
                <article>
                    <a href="{{ $heroPost->url() }}" class="group block overflow-hidden border border-rule bg-paper-deep">
                        <img
                            src="{{ $heroPost->coverImageUrl() }}"
                            alt="{{ $heroPost->cover_image_alt ?? $heroPost->title }}"
                            class="aspect-[16/10] w-full object-cover transition duration-500 ease-out group-hover:scale-[1.02]"
                            loading="eager"
                            fetchpriority="high"
                        >
                    </a>

                    <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-2 kicker">
                        <span class="bg-accent-soft px-2 py-1 text-accent">
                            {{ $heroPost->kicker ?: 'Latest dispatch' }}
                        </span>
                        <span class="text-muted">{{ $heroPost->sectionLabel() }}</span>
                        <span class="text-rule" aria-hidden="true">/</span>
                        <span class="text-muted">{{ ($heroPost->published_at ?? $heroPost->created_at)?->format('M j, Y') }}</span>
                    </div>

                    <h1 class="mt-4 max-w-3xl font-display text-[2.6rem] leading-[0.95] tracking-[-0.02em] sm:text-6xl lg:text-[4.25rem]">
                        <a href="{{ $heroPost->url() }}" class="hover:text-accent">
                            {{ $heroPost->title }}
                        </a>
                    </h1>

                    @if ($heroPost->deck)
                        <p class="mt-5 max-w-2xl text-lg leading-relaxed text-ink-soft">
                            {{ $heroPost->deck }}
                        </p>
                    @endif

                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-4 border-t border-rule pt-5">
                        <div>
                            <p class="text-sm font-medium">{{ $heroPost->author?->name ?? 'TriqFlow Editorial Desk' }}</p>
                            <p class="mt-0.5 text-[11px] uppercase tracking-[0.14em] text-muted">
                                {{ $heroPost->kindLabel() }} &middot; {{ $heroPost->read_minutes }} min read
                            </p>
                        </div>

                        <a href="{{ $heroPost->url() }}" class="inline-flex items-center gap-2 bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent sm:ml-auto">
                            Read the article
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @elseif ($featured)
                <article>
                    <a href="{{ route('listings.show', $featured) }}" class="group block overflow-hidden">
                        <x-cover :listing="$featured" label="The cover story" class="aspect-[16/10] w-full" />
                    </a>

                    <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-2 kicker">
                        <span class="bg-accent-soft px-2 py-1 text-accent">
                            {{ $featured->editorial_kicker ?? 'Editor’s feature' }}
                        </span>
                        <span class="text-muted">{{ $featured->category?->name }}</span>
                        <span class="text-rule" aria-hidden="true">/</span>
                        <span class="text-muted">{{ ($featured->published_at ?? $featured->created_at)?->format('M j, Y') }}</span>
                    </div>

                    <h1 class="mt-4 max-w-3xl font-display text-[2.6rem] leading-[0.95] tracking-[-0.02em] sm:text-6xl lg:text-[4.25rem]">
                        <a href="{{ route('listings.show', $featured) }}" class="hover:text-accent">
                            {{ $featured->title }}
                        </a>
                    </h1>

                    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-ink-soft">
                        {{ $featured->tagline }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-4 border-t border-rule pt-5">
                        <div>
                            <p class="text-sm font-medium">{{ $featured->user?->name }}</p>
                            <p class="mt-0.5 text-[11px] uppercase tracking-[0.14em] text-muted">
                                {{ $featured->compatibility_version ?? 'Verified listing' }}
                            </p>
                        </div>

                        <div class="hidden h-9 w-px bg-rule sm:block" aria-hidden="true"></div>

                        <div>
                            <x-price :listing="$featured" class="font-display text-2xl" />
                            @if ($featured->compare_at_price && (float) $featured->compare_at_price > (float) $featured->price)
                                <span class="ml-2 text-sm text-muted line-through">
                                    ₹{{ number_format((float) $featured->compare_at_price, 0) }}
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('listings.show', $featured) }}" class="inline-flex items-center gap-2 bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent sm:ml-auto">
                            Read the listing
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @else
                <div class="border border-rule bg-paper-deep p-10 text-center">
                    <p class="kicker text-accent">Coming soon</p>
                    <h1 class="mt-3 font-display text-5xl">The first issue is at the printers.</h1>
                    <p class="mx-auto mt-4 max-w-md text-sm text-ink-soft">
                        Listings are being read, tested and signed off. Check back shortly.
                    </p>
                </div>
            @endif
        </div>

        <aside class="mt-12 min-w-0 border-t border-rule pt-8 lg:col-span-4 lg:mt-0 lg:border-t-0 lg:border-l lg:pl-10 lg:pt-0">
            <div class="flex items-baseline justify-between border-b-2 border-ink pb-3">
                <h2 class="kicker">Most popular</h2>
                <span class="kicker text-muted">This week</span>
            </div>

            <ol class="divide-y divide-rule">
                @foreach ($popular as $index => $listing)
                    <li>
                        <a href="{{ route('listings.show', $listing) }}" class="group flex gap-4 py-4">
                            <span class="w-7 shrink-0 font-display text-2xl leading-none text-rule transition group-hover:text-accent">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div class="min-w-0">
                                <p class="kicker text-[9px] text-accent">{{ $listing->category?->name }}</p>
                                <h3 class="mt-1 text-[15px] font-medium leading-snug group-hover:underline">
                                    {{ $listing->title }}
                                </h3>
                                <p class="mt-1 text-[10px] uppercase tracking-[0.14em] text-muted">
                                    {{ number_format($listing->upvotes_count) }} upvotes &middot;
                                    {{ $listing->isPaid() ? 'Paid' : 'Free' }}
                                </p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ol>

            <div class="mt-6 border border-rule bg-paper-deep p-5">
                <p class="kicker text-accent">The briefing</p>
                <p class="mt-2 font-display text-2xl leading-tight">
                    The only AI workflows worth installing, every Tuesday.
                </p>
                <p class="mt-2 text-xs leading-relaxed text-muted">
                    One email. No hype, no affiliate filler, no launch-week theatre.
                </p>
                <a href="#briefing" class="mt-4 inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:text-accent">
                    Join the list
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </aside>
    </section>

    {{-- Who TriqFlow is built for (3 target audiences) --}}
    <section class="border-t border-rule bg-white py-12 lg:py-16" aria-label="Who TriqFlow serves">
        <div class="shell">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-rule pb-4">
                <div>
                    <p class="kicker text-accent">Discover &middot; Build &middot; Automate</p>
                    <h2 class="mt-1 font-display text-3xl tracking-[-0.02em] lg:text-4xl">
                        Built for the teams shipping real AI systems
                    </h2>
                </div>
                <a href="{{ route('pages.about') }}" class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted transition hover:text-accent">
                    Editorial standards &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                <div class="flex flex-col justify-between border border-rule bg-paper p-6">
                    <div>
                        <p class="kicker text-accent">01 &middot; AI Developers &amp; Engineers</p>
                        <h3 class="mt-2 font-display text-2xl leading-tight">Production architectures &amp; dev tools</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Harness engineering, MCP servers, inference benchmarks, and reproducible multi-agent patterns.
                        </p>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-3 text-[10px] font-semibold uppercase tracking-[0.16em]">
                        <a href="{{ route('sections.show', 'ai-agents') }}" class="text-ink hover:text-accent">AI Agents &rarr;</a>
                        <a href="{{ route('sections.show', 'developer-tools') }}" class="text-ink hover:text-accent">Developer Tools &rarr;</a>
                    </div>
                </div>

                <div class="flex flex-col justify-between border border-rule bg-paper p-6">
                    <div>
                        <p class="kicker text-accent">02 &middot; Technical Founders &amp; Startups</p>
                        <h3 class="mt-2 font-display text-2xl leading-tight">Cost, latency &amp; stack decisions</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Primary-source model intelligence, real token cost comparisons, and step-by-step implementation guides.
                        </p>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-3 text-[10px] font-semibold uppercase tracking-[0.16em]">
                        <a href="{{ route('sections.show', 'research') }}" class="text-ink hover:text-accent">Research &rarr;</a>
                        <a href="{{ route('sections.show', 'tutorials') }}" class="text-ink hover:text-accent">Tutorials &rarr;</a>
                    </div>
                </div>

                <div class="flex flex-col justify-between border border-rule bg-paper p-6">
                    <div>
                        <p class="kicker text-accent">03 &middot; Business Owners &amp; Operators</p>
                        <h3 class="mt-2 font-display text-2xl leading-tight">Practical automation blueprints</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Downloadable n8n workflows, CRM &amp; WhatsApp pipelines, and vetted automation packs ready to deploy.
                        </p>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-3 text-[10px] font-semibold uppercase tracking-[0.16em]">
                        <a href="{{ route('sections.show', 'automation') }}" class="text-ink hover:text-accent">Automation &rarr;</a>
                        <a href="{{ route('pages.resources') }}" class="text-ink hover:text-accent">Resources &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- By the numbers --}}
    <section class="border-y border-rule bg-paper-deep" aria-label="TriqFlow by the numbers">
        <div class="shell grid grid-cols-2 gap-px bg-rule lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="bg-paper-deep px-5 py-7 lg:px-8">
                    <p class="kicker text-muted">{{ $stat['label'] }}</p>
                    <p class="mt-2 font-display text-4xl leading-none tabular-nums">
                        {{ number_format($stat['value']) }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Paid marketplace --}}
    <section id="workflows" class="shell py-14 lg:py-20">
        <div class="flex flex-wrap items-end justify-between gap-6 border-b-2 border-ink pb-4">
            <div>
                <p class="kicker text-accent">The marketplace</p>
                <h2 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em] lg:text-5xl">
                    Workflows worth buying
                </h2>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-muted">
                Paid packs ship with a working setup guide, a licence key and ten downloads. No subscriptions.
            </p>
        </div>

        <div class="mt-10 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($paidListings as $listing)
                <x-listing-card :listing="$listing" />
            @endforeach
        </div>
    </section>

    {{-- Free directory --}}
    <section id="directory" class="bg-ink text-paper">
        <div class="shell py-14 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-6 border-b border-paper/20 pb-4">
                <div>
                    <p class="kicker text-accent-soft">The directory</p>
                    <h2 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em] text-paper lg:text-5xl">
                        Free, and worth your time
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-paper/60">
                    Open-source servers, rule packs and skills we use ourselves. No paywall, no sign-up.
                </p>
            </div>

            <div class="mt-4 grid gap-x-12 lg:grid-cols-2">
                @foreach ($directory as $index => $listing)
                    <a href="{{ route('listings.show', $listing) }}" class="group flex min-w-0 items-start gap-4 border-b border-paper/15 py-6 sm:gap-5">
                        <span class="w-8 shrink-0 font-display text-2xl leading-none text-paper/25 transition group-hover:text-accent-soft">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="kicker text-[9px] text-paper/50">{{ $listing->category?->name }}</p>
                            <h3 class="mt-1.5 font-display text-2xl leading-tight text-paper transition group-hover:text-accent-soft">
                                {{ $listing->title }}
                            </h3>
                            <p class="mt-1 line-clamp-2 text-sm leading-relaxed text-paper/60">
                                {{ $listing->tagline }}
                            </p>
                            <p class="mt-2 text-[10px] uppercase tracking-[0.16em] text-paper/40">
                                &uarr; {{ number_format($listing->upvotes_count) }} upvotes
                            </p>
                        </div>

                        <span class="mt-1 grid size-9 shrink-0 place-items-center rounded-full border border-paper/25 text-paper/70 transition group-hover:border-accent-soft group-hover:text-accent-soft" aria-hidden="true">
                            &nearr;
                        </span>
                    </a>
                @endforeach
            </div>

            <a href="{{ route('market.directory') }}" class="mt-8 inline-flex items-center gap-2 border border-paper/30 px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-paper hover:text-ink">
                Browse by category
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>

    {{-- New this week --}}
    <section id="new" class="shell py-14 lg:py-20">
        <div class="flex items-end justify-between gap-6 border-b border-rule pb-4">
            <div>
                <p class="kicker text-accent">Fresh off the desk</p>
                <h2 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em] lg:text-5xl">
                    New this week
                </h2>
            </div>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-3">
            @foreach ($latest as $index => $listing)
                <article class="flex flex-col border-t-2 border-ink pt-5">
                    <div class="flex items-baseline justify-between">
                        <span class="font-display text-2xl leading-none text-rule">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="kicker text-[9px] text-muted">{{ ($listing->published_at ?? $listing->created_at)?->diffForHumans() }}</span>
                    </div>

                    <p class="mt-4 kicker text-accent">{{ $listing->category?->name }}</p>

                    <h3 class="mt-2 font-display text-3xl leading-[1.05]">
                        <a href="{{ route('listings.show', $listing) }}" class="hover:text-accent">
                            {{ $listing->title }}
                        </a>
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                        {{ $listing->tagline }}
                    </p>

                    <div class="mt-5 flex items-center justify-between border-t border-rule pt-3">
                        <span class="text-[11px] uppercase tracking-[0.14em] text-muted">
                            {{ $listing->compatibility_version ?? $listing->category?->name }}
                        </span>
                        <x-price :listing="$listing" class="text-sm font-semibold" />
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- From the desk --}}
    <section id="desk" class="border-t border-rule bg-ink text-paper">
        <div class="shell py-14 lg:py-20">
            <div class="grid gap-10 lg:grid-cols-[0.85fr_1.4fr] lg:gap-16">
                <div class="min-w-0">
                    <p class="kicker text-accent-soft">From the desk</p>

                    <h2 class="mt-3 font-display text-4xl leading-[0.98] tracking-[-0.02em] text-paper lg:text-5xl">
                        What we tested, what broke, what we rejected.
                    </h2>

                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-paper/60">
                        Dispatches from the same desk that reviews the listings. No press releases, no launch-week theatre.
                    </p>

                    <a href="{{ route('sections.show', 'ai-news') }}" class="mt-6 inline-flex items-center gap-2 border border-paper/30 px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-paper hover:text-ink">
                        Explore AI News
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="min-w-0 divide-y divide-paper/15 border-t border-paper/15">
                    @foreach ($dispatches as $dispatch)
                        <article class="reveal grid gap-3 py-6 sm:grid-cols-[7rem_1fr] sm:gap-6">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-accent-soft">
                                    {{ $dispatch->kindLabel() }}
                                </p>
                                <p class="mt-1 text-[10px] uppercase tracking-[0.14em] text-paper/40">
                                    {{ $dispatch->read_minutes }} min read
                                </p>
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-display text-2xl leading-[1.1] text-paper lg:text-[1.75rem]">
                                    <a href="{{ $dispatch->url() }}" class="transition hover:text-accent-soft">
                                        {{ $dispatch->title }}
                                    </a>
                                </h3>

                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-paper/60">
                                    {{ $dispatch->deck }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section id="categories" class="border-y border-rule bg-paper-deep">
        <div class="shell py-14 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="kicker text-accent">Browse the stacks</p>
                    <h2 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em] lg:text-5xl">
                        By discipline
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-muted">
                    Seven shelves, one editorial filter. Pick the stack you ship with.
                </p>
            </div>

            <div class="mt-10 grid gap-px border border-rule bg-rule sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($categories as $index => $category)
                    <a href="{{ route('home') }}#workflows" class="group flex min-h-40 flex-col justify-between bg-paper p-6 transition hover:bg-white">
                        <div class="flex items-start justify-between">
                            <span class="kicker text-muted">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-muted transition group-hover:text-accent" aria-hidden="true">&rarr;</span>
                        </div>

                        <div>
                            <h3 class="font-display text-2xl leading-tight group-hover:text-accent">
                                {{ $category->name }}
                            </h3>
                            <p class="mt-1 text-[10px] uppercase tracking-[0.16em] text-muted">
                                {{ $category->listings_count }} {{ \Illuminate\Support\Str::plural('listing', $category->listings_count) }}
                            </p>
                        </div>
                    </a>
                @endforeach

                <a href="{{ route('home') }}#workflows" class="group flex min-h-40 flex-col justify-between bg-ink p-6 text-paper transition hover:bg-accent">
                    <div class="flex items-start justify-between">
                        <span class="kicker text-paper/50">All shelves</span>
                        <span class="text-paper/60 transition group-hover:text-white" aria-hidden="true">&rarr;</span>
                    </div>

                    <div>
                        <h3 class="font-display text-2xl leading-tight">See every listing</h3>
                        <p class="mt-1 text-[10px] uppercase tracking-[0.16em] text-paper/50">
                            The full catalogue
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- The standard --}}
    <section id="standard" class="shell py-16 lg:py-24">
        <div class="mx-auto max-w-4xl text-center">
            <p class="kicker text-accent">The TriqFlow standard</p>

            <blockquote class="mt-6 font-display text-3xl leading-[1.15] tracking-[-0.01em] sm:text-4xl lg:text-5xl">
                &ldquo;We read every workflow before it gets a listing. If it doesn&rsquo;t survive a real production week, it doesn&rsquo;t get a cover.&rdquo;
            </blockquote>

            <p class="mt-6 kicker text-muted">The editorial desk</p>
        </div>

        <div class="mx-auto mt-12 grid max-w-5xl gap-px bg-rule sm:grid-cols-3">
            @foreach ([
                ['title' => 'Read before listed', 'copy' => 'A human opens the file, runs the setup guide and checks the edge cases before anything is published.'],
                ['title' => 'Reproducible setup', 'copy' => 'Every paid pack ships with the schema, credentials checklist and a guide that works on a clean install.'],
                ['title' => 'Yours, permanently', 'copy' => 'One payment, a licence key and ten downloads. No seat counts, no subscription traps.'],
            ] as $pillar)
                <div class="bg-paper px-6 py-7">
                    <h3 class="font-display text-2xl leading-tight">{{ $pillar['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $pillar['copy'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
    {{-- Newsletter --}}
    <section id="briefing" class="bg-accent text-white">
        <div class="shell grid gap-8 py-12 lg:grid-cols-2 lg:items-center lg:py-16">
            <div>
                <p class="kicker text-white/70">The operator&rsquo;s briefing</p>
                <h2 class="mt-3 max-w-md font-display text-4xl leading-[1.05] tracking-[-0.01em] lg:text-5xl">
                    The week in AI automation, minus the noise.
                </h2>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-white/75">
                    New listings, teardown notes and the workflows our readers actually kept. Every Tuesday.
                </p>
            </div>

            <div>
                <form method="POST" action="{{ route('newsletter.store') }}" class="flex flex-col gap-3 sm:flex-row">
                    @csrf
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input
                        id="newsletter-email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="you@company.com"
                        class="min-w-0 flex-1 border border-white/40 bg-white/10 px-4 py-3.5 text-sm text-white placeholder:text-white/55 focus:border-white focus:bg-white/15 focus:outline-none"
                    >
                    <button type="submit" class="bg-white px-6 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:bg-paper">
                        Subscribe
                    </button>
                </form>

                @if (session('newsletter_status'))
                    <p class="mt-3 text-sm text-white/90">{{ session('newsletter_status') }}</p>
                @endif

                @error('email')
                    <p class="mt-3 text-sm text-white">{{ $message }}</p>
                @enderror

                <p class="mt-3 text-[11px] uppercase tracking-[0.16em] text-white/50">
                    No spam. Unsubscribe in one click.
                </p>
            </div>
        </div>
    </section>

@endsection
