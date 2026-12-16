@extends('layouts.app')

@section('title', 'Resources, Blueprints & Templates — TriqFlow')
@section('meta_description', 'Downloadable n8n workflow JSON templates, AI agent architecture blueprints, MCP servers, skills, and free developer resources.')
@section('canonical', route('pages.resources'))

@section('content')
    <section class="border-b border-rule py-12 lg:py-16">
        <div class="shell max-w-4xl">
            <p class="kicker text-accent">Resources Hub</p>
            <h1 class="mt-3 font-display text-4xl leading-[0.96] tracking-[-0.02em] sm:text-5xl">
                Blueprints, Templates &amp; Free Tools
            </h1>
            <p class="mt-4 text-lg leading-relaxed text-ink-soft">
                Downloadable n8n workflow templates, reference architectures, Claude rules, Cursor SKILL.md packs, and vetted free directory tools.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('market.skills') }}" class="border border-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink hover:bg-ink hover:text-paper">Skills &amp; Rules</a>
                <a href="{{ route('market.directory') }}" class="border border-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink hover:bg-ink hover:text-paper">Free Directory</a>
                <a href="{{ route('sections.show', 'automation') }}" class="border border-rule px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-soft hover:border-ink hover:text-ink">Automation Blueprints</a>
            </div>
        </div>
    </section>

    @if ($postsWithAttachments->isNotEmpty())
        <section class="shell border-b border-rule py-12">
            <h2 class="kicker text-muted">Article Attachments &amp; Blueprints</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                @foreach ($postsWithAttachments as $post)
                    <div class="border border-rule bg-white p-6">
                        <p class="kicker text-accent">{{ $post->sectionLabel() }}</p>
                        <h3 class="mt-2 font-display text-2xl">
                            <a href="{{ $post->url() }}" class="hover:text-accent">{{ $post->title }}</a>
                        </h3>
                        <ul class="mt-4 space-y-2 border-t border-rule pt-4">
                            @foreach ($post->attachments ?? [] as $attachment)
                                <li class="flex items-center justify-between gap-4 text-sm">
                                    <a href="{{ $attachment['url'] }}" target="_blank" rel="noopener noreferrer" class="font-medium underline hover:text-accent">
                                        {{ $attachment['label'] }}
                                    </a>
                                    @if (! empty($attachment['format']))
                                        <span class="kicker text-muted">{{ $attachment['format'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="shell border-b border-rule py-12">
        <div class="flex items-end justify-between border-b border-rule pb-4">
            <div>
                <p class="kicker text-accent">Engineering Runbooks</p>
                <h2 class="mt-1 font-display text-3xl tracking-[-0.02em]">Production Teardowns &amp; Checklists</h2>
            </div>
            <a href="{{ route('sections.show', 'tutorials') }}" class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink hover:text-accent">All tutorials &rarr;</a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($blueprints as $post)
                <article class="flex flex-col justify-between border border-rule bg-white p-6 transition hover:border-ink">
                    <div>
                        <div class="flex items-center justify-between gap-2 kicker text-muted">
                            <span class="text-accent">{{ $post->sectionLabel() }}</span>
                            <span>{{ $post->read_minutes }} min</span>
                        </div>
                        <h3 class="mt-3 font-display text-2xl leading-tight">
                            <a href="{{ $post->url() }}" class="hover:text-accent">{{ $post->title }}</a>
                        </h3>
                        @if ($post->deck)
                            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $post->deck }}</p>
                        @endif
                    </div>
                    <a href="{{ $post->url() }}" class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink hover:text-accent">Read blueprint &rarr;</a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="shell py-12">
        <div class="grid gap-6 md:grid-cols-3">
            <a href="{{ route('market.directory') }}" class="group border border-rule bg-paper-deep p-6 transition hover:border-ink">
                <p class="kicker text-accent">Open Catalogue &middot; {{ $directoryCount }} Tools</p>
                <h2 class="mt-2 font-display text-2xl group-hover:text-accent">Free Directory</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-soft">Self-hosted n8n workflows, MCP servers, and agent starter kits with full setup guides and cost-per-run notes.</p>
                <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink">Browse free directory &rarr;</p>
            </a>

            <a href="{{ route('market.skills') }}" class="group border border-rule bg-paper-deep p-6 transition hover:border-ink">
                <p class="kicker text-accent">Coding Agents &middot; {{ $skillsCount }} Packs</p>
                <h2 class="mt-2 font-display text-2xl group-hover:text-accent">Skills &amp; Rules</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-soft">Drop-in Claude Rules, Cursor SKILL.md packs, and security hooks tested against production repositories.</p>
                <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink">Browse skills &amp; rules &rarr;</p>
            </a>

            <a href="{{ route('submissions.create') }}" class="group border border-rule bg-paper-deep p-6 transition hover:border-ink">
                <p class="kicker text-accent">Community Desk</p>
                <h2 class="mt-2 font-display text-2xl group-hover:text-accent">Submit a Blueprint</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-soft">Built a reliable MCP server, n8n dead-letter kit, or agent skill? Submit it for editorial review and listing.</p>
                <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink">Submit tool &rarr;</p>
            </a>
        </div>
    </section>
@endsection
