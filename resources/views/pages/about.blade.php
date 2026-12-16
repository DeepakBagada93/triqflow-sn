@extends('layouts.app')

@section('title', 'About & Editorial Standards — TriqFlow')
@section('meta_description', 'TriqFlow — Discover. Build. Automate. Learn about our mission, 5 content pillars, primary-source policy, and editorial verification standards.')
@section('canonical', route('pages.about'))

@section('schema')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            'name' => 'About & Editorial Standards — TriqFlow',
            'url' => route('pages.about'),
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => 'TriqFlow',
                'url' => route('home'),
                'slogan' => 'Discover. Build. Automate.',
                'founder' => [
                    '@type' => 'Person',
                    'name' => 'Deepak Bagada',
                    'url' => 'https://deepakbagada.in/',
                    'sameAs' => ['https://deepakbagada.in/', 'https://saasnext.in/'],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')
    <section class="border-b border-rule py-12 lg:py-16">
        <div class="shell max-w-4xl">
            <p class="kicker text-accent">TriqFlow &middot; Discover. Build. Automate.</p>
            <h1 class="mt-3 font-display text-4xl leading-[0.96] tracking-[-0.02em] sm:text-5xl lg:text-6xl">
                Connecting AI intelligence with practical implementation.
            </h1>
            <p class="mt-6 text-xl leading-relaxed text-ink-soft">
                TriqFlow is a global AI intelligence and automation engineering platform built for AI developers, technical founders, and business owners who want verified systems—not hype.
            </p>
        </div>
    </section>

    <section class="shell py-12 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="min-w-0 space-y-8 lg:col-span-8">
                <div>
                    <h2 class="font-display text-3xl tracking-[-0.02em]">Our Editorial &amp; Engineering Standards</h2>
                    <p class="mt-3 text-base leading-relaxed text-ink-soft">
                        Every article, teardown, and blueprint published on TriqFlow goes through a structured verification process before it goes live.
                    </p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="border border-rule bg-white p-6">
                        <p class="kicker text-accent">01 &middot; Primary-Source Policy</p>
                        <h3 class="mt-2 font-display text-xl">Direct citations only</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Claims about model releases, benchmarks, APIs, and frameworks must link directly to official blogs, documentation, papers, or GitHub repositories.
                        </p>
                    </div>

                    <div class="border border-rule bg-white p-6">
                        <p class="kicker text-accent">02 &middot; Fact vs. Opinion</p>
                        <h3 class="mt-2 font-display text-xl">Clear separation</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Empirical measurements, pricing, and specs are separated from editorial analysis and architectural recommendations.
                        </p>
                    </div>

                    <div class="border border-rule bg-white p-6">
                        <p class="kicker text-accent">03 &middot; Reproducible Research</p>
                        <h3 class="mt-2 font-display text-xl">No fabricated benchmarks</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Original experiments in our Research pillar only publish real, measured numbers with methodology, hardware/model versions, and reproducible steps.
                        </p>
                    </div>

                    <div class="border border-rule bg-white p-6">
                        <p class="kicker text-accent">04 &middot; Hands-On Testing</p>
                        <h3 class="mt-2 font-display text-xl">Read before listed</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            Workflows, MCP servers, and agent packs in our directory are inspected for real error handling, cost visibility, and production readiness.
                        </p>
                    </div>
                </div>

                <div class="border-t border-rule pt-8">
                    <h2 class="font-display text-3xl tracking-[-0.02em]">Editorial Leadership &amp; Engineering Provenance</h2>
                    <p class="mt-3 text-base leading-relaxed text-ink-soft">
                        TriqFlow is led by <a href="https://deepakbagada.in/" target="_blank" rel="noopener noreferrer" class="underline hover:text-accent">Deepak Bagada</a> (AI Agent Architect, Full-Stack Web Developer, and Founder of <a href="https://saasnext.in/" target="_blank" rel="noopener noreferrer" class="underline hover:text-accent">Topclues Solutions / SaaS Next</a>). Every guide, teardown, and workflow blueprint is grounded in production systems built with Laravel, Next.js, n8n, LangGraph, and the Model Context Protocol.
                    </p>
                    <p class="mt-3 text-base leading-relaxed text-ink-soft">
                        Unlike generic AI aggregators, we never publish unverified benchmarks or scraped listicles. When we compare inference providers, agent SDKs, or MCP servers, we document the exact model versions, retry policies, and failure modes observed in testing—and we state clearly who should not use a given tool.
                    </p>
                </div>
            </div>

            <aside class="min-w-0 space-y-6 lg:col-span-4">
                <div class="border border-rule bg-paper-deep p-6">
                    <p class="kicker text-muted">Five Content Pillars</p>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li><a href="{{ route('sections.show', 'ai-news') }}" class="font-medium hover:text-accent">AI Intelligence (20%) &rarr;</a></li>
                        <li><a href="{{ route('sections.show', 'ai-agents') }}" class="font-medium hover:text-accent">AI Agents &amp; Engineering (25%) &rarr;</a></li>
                        <li><a href="{{ route('sections.show', 'automation') }}" class="font-medium hover:text-accent">AI Automation &amp; Workflows (25%) &rarr;</a></li>
                        <li><a href="{{ route('sections.show', 'developer-tools') }}" class="font-medium hover:text-accent">AI Developer Tools (15%) &rarr;</a></li>
                        <li><a href="{{ route('sections.show', 'research') }}" class="font-medium hover:text-accent">AI Experiments &amp; Case Studies (15%) &rarr;</a></li>
                    </ul>
                </div>

                <div class="border border-rule bg-white p-6">
                    <p class="kicker text-muted">More</p>
                    <div class="mt-4 flex flex-col gap-2 text-sm">
                        <a href="{{ route('authors.index') }}" class="hover:text-accent">Meet the Authors &rarr;</a>
                        <a href="{{ route('pages.standards') }}" class="hover:text-accent">Full Marketplace Charter &rarr;</a>
                        <a href="{{ route('pages.contact') }}" class="hover:text-accent">Contact &amp; Partnerships &rarr;</a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
