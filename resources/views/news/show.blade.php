@extends('layouts.app')

@section('title', $post->title.' — TriqFlow')
@section('meta_description', $post->deck ?? 'An engineering dispatch from TriqFlow.')
@section('canonical', $post->url())
@section('og_type', 'article')
@section('og_image', $post->coverImageUrl())
@section('twitter_card', 'summary_large_image')

@php
    $schemaType = $post->sectionSlug() === 'ai-news' ? 'NewsArticle' : 'TechArticle';
    $modifiedAt = $post->last_reviewed_at ?? $post->updated_at;
    $authorSchema = array_filter([
        '@type' => 'Person',
        'name' => $post->author?->name ?? 'TriqFlow Editorial Desk',
        'url' => $post->author?->authorUrl(),
    ]);
@endphp

@section('schema')
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => $schemaType,
            'headline' => $post->title,
            'description' => $post->deck,
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $modifiedAt->toAtomString(),
            'author' => $authorSchema,
            'publisher' => ['@type' => 'Organization', 'name' => 'TriqFlow', 'url' => route('home')],
            'mainEntityOfPage' => $post->url(),
            'image' => $post->coverImageUrl(),
            'articleSection' => $post->sectionLabel(),
            'keywords' => implode(', ', $post->tags ?? []),
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $post->sectionLabel(), 'item' => route('sections.show', $post->sectionSlug())],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => $post->url()],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')

    <div class="shell py-6">
        <nav aria-label="Breadcrumb" class="no-scrollbar flex items-center gap-2 overflow-x-auto text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">
            <a href="{{ route('home') }}" class="shrink-0 transition hover:text-ink">Home</a>
            <span class="text-rule" aria-hidden="true">/</span>
            <a href="{{ route('sections.show', $post->sectionSlug()) }}" class="shrink-0 transition hover:text-ink">{{ $post->sectionLabel() }}</a>
            <span class="text-rule" aria-hidden="true">/</span>
            <span class="truncate text-ink">{{ $post->kindLabel() }}</span>
        </nav>
    </div>

    <article class="shell pb-14">
        <header class="max-w-3xl" data-history-title="{{ $post->title }}" data-history-meta="{{ $post->sectionLabel() }} · {{ $post->kindLabel() }}">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-2 kicker">
                <a href="{{ route('sections.show', $post->sectionSlug()) }}" class="bg-accent px-2 py-1 text-white">{{ $post->sectionLabel() }}</a>
                <span class="text-muted">{{ $post->kindLabel() }}</span>
                <span class="text-rule" aria-hidden="true">/</span>
                <span class="text-muted">{{ $post->read_minutes }} min read</span>
                <span class="text-rule" aria-hidden="true">/</span>
                <time datetime="{{ $post->published_at?->toDateString() }}" class="text-muted">
                    Published {{ $post->published_at?->format('F j, Y') }}
                </time>
                <span class="text-rule" aria-hidden="true">/</span>
                <time datetime="{{ $modifiedAt->toDateString() }}" class="text-muted">
                    Updated {{ $modifiedAt->format('F j, Y') }}
                </time>
            </div>

            <h1 class="mt-4 font-display text-4xl leading-[0.97] tracking-[-0.02em] sm:text-5xl lg:text-[3.6rem]">
                {{ $post->title }}
            </h1>

            @if ($post->deck)
                <p class="mt-5 text-xl leading-relaxed text-ink-soft">
                    {{ $post->deck }}
                </p>
            @endif

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-rule py-4">
                <div class="flex items-center gap-3">
                    <span class="grid size-9 place-items-center rounded-full bg-ink font-display text-sm text-paper">
                        {{ \Illuminate\Support\Str::of($post->author?->name ?? 'TF')->substr(0, 1) }}
                    </span>
                    <div>
                        @if ($post->author?->authorUrl())
                            <a href="{{ $post->author->authorUrl() }}" class="text-sm font-medium hover:text-accent">
                                {{ $post->author->name }}
                            </a>
                        @else
                            <p class="text-sm font-medium">{{ $post->author?->name ?? 'TriqFlow Editorial Desk' }}</p>
                        @endif
                        <p class="text-[10px] uppercase tracking-[0.14em] text-muted">
                            {{ $post->author?->editorial_role ?: $post->pillarLabel() }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" data-copy="#share-url" class="border border-rule px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:border-ink hover:text-ink">
                        Copy link
                    </button>
                    <a href="https://x.com/intent/tweet?text={{ rawurlencode($post->title) }}&url={{ rawurlencode($post->url()) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="border border-rule px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:border-ink hover:text-ink">
                        Post on X
                    </a>
                </div>
            </div>

            <p id="share-url" class="sr-only">{{ $post->url() }}</p>
        </header>

        <div class="mt-8 grid gap-12 lg:grid-cols-12 lg:gap-0">
            <div class="min-w-0 lg:col-span-8 lg:pr-12">
                @if ($post->cover_image)
                    <figure class="mb-8 overflow-hidden border border-rule bg-paper-deep">
                        <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->cover_image_alt ?? $post->title }}" class="aspect-[16/9] w-full object-cover" loading="eager">
                    </figure>
                @endif
                <div class="editorial dropcap">
                    {!! \Illuminate\Support\Str::markdown($post->body) !!}
                </div>

                @if (! empty($post->attachments))
                    <section class="mt-10 border border-rule bg-paper-deep p-6">
                        <h2 class="kicker text-accent">Downloadable Templates &amp; Blueprints</h2>
                        <ul class="mt-4 space-y-3 text-sm">
                            @foreach ($post->attachments as $attachment)
                                <li class="flex flex-wrap items-center justify-between gap-3 border-b border-rule pb-3 last:border-b-0 last:pb-0">
                                    <a href="{{ $attachment['url'] }}" target="_blank" rel="noopener noreferrer" class="font-medium underline decoration-rule underline-offset-4 hover:text-accent">
                                        {{ $attachment['label'] }}
                                    </a>
                                    @if (! empty($attachment['format']))
                                        <span class="border border-rule bg-white px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">
                                            {{ $attachment['format'] }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if (! empty($post->sources))
                    <section class="mt-12 border-t-2 border-ink pt-6">
                        <h2 class="kicker text-muted">Primary Sources &amp; Verification</h2>
                        <ol class="mt-3 space-y-2.5 text-sm leading-relaxed text-ink-soft">
                            @foreach ($post->sources as $source)
                                <li class="flex flex-wrap items-center gap-3">
                                    <span class="shrink-0 font-display text-muted">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    @if (! empty($source['url']))
                                        <a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer nofollow" class="underline decoration-rule underline-offset-4 transition hover:text-accent">
                                            {{ $source['label'] ?? $source['url'] }}
                                        </a>
                                    @else
                                        <span>{{ $source['label'] ?? '' }}</span>
                                    @endif
                                    @if (! empty($source['type']))
                                        <span class="border border-rule px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-muted">
                                            {{ \App\Models\Post::SOURCE_TYPES[$source['type']] ?? $source['type'] }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif

                @if (! empty($post->tags))
                    <div class="mt-8 flex flex-wrap gap-2">
                        @foreach ($post->tags as $tag)
                            <span class="border border-rule px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="min-w-0 lg:col-span-4">
                <div class="lg:sticky lg:top-24">
                    @if ($post->listing)
                        <div class="border border-rule bg-white p-6">
                            <p class="kicker text-accent">The listing in this piece</p>

                            <h2 class="mt-2 font-display text-2xl leading-tight">
                                <a href="{{ route('listings.show', $post->listing) }}" class="hover:text-accent">
                                    {{ $post->listing->title }}
                                </a>
                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                                {{ $post->listing->tagline }}
                            </p>

                            <div class="mt-4 flex items-center justify-between border-t border-rule pt-3">
                                <x-price :listing="$post->listing" class="text-sm font-semibold" />
                                <span class="text-[10px] uppercase tracking-[0.14em] text-muted">
                                    {{ $post->listing->category?->name }}
                                </span>
                            </div>

                            <a href="{{ route('listings.show', $post->listing) }}" class="mt-4 flex w-full items-center justify-center gap-2 bg-ink px-4 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                                Read the listing
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    @endif

                    <div class="mt-6 border border-rule bg-paper-deep p-6">
                        <p class="kicker text-accent">The briefing</p>
                        <p class="mt-2 font-display text-2xl leading-tight">
                            One email, every Tuesday. What we tested and what we rejected.
                        </p>

                        <form method="POST" action="{{ route('newsletter.store') }}" class="mt-4 space-y-2">
                            @csrf
                            <input type="hidden" name="source" value="dispatch">
                            <label for="dispatch-email" class="sr-only">Email address</label>
                            <input id="dispatch-email" type="email" name="email" required placeholder="you@company.com"
                                class="w-full border border-rule bg-white px-3 py-2.5 text-sm placeholder:text-muted focus:border-ink focus:outline-none">
                            <button type="submit" class="w-full bg-ink px-4 py-2.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                                Subscribe
                            </button>
                        </form>

                        @if (session('newsletter_status'))
                            <p class="mt-3 text-xs text-ink-soft">{{ session('newsletter_status') }}</p>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-rule bg-paper-deep">
            <div class="shell py-12 lg:py-16">
                <div class="flex items-end justify-between gap-6 border-b-2 border-ink pb-4">
                    <h2 class="font-display text-3xl leading-none lg:text-4xl">More in {{ $post->sectionLabel() }}</h2>
                    <a href="{{ route('sections.show', $post->sectionSlug()) }}" class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted transition hover:text-accent">
                        All {{ $post->sectionLabel() }} &rarr;
                    </a>
                </div>

                <div class="mt-8 grid gap-8 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <article class="reveal border-t border-rule pt-5">
                            <p class="kicker text-accent">{{ $item->sectionLabel() }} &middot; {{ $item->kindLabel() }}</p>
                            <h3 class="mt-2 font-display text-2xl leading-[1.1]">
                                <a href="{{ $item->url() }}" class="hover:text-accent">{{ $item->title }}</a>
                            </h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-soft">{{ $item->deck }}</p>
                            <p class="mt-3 text-[10px] uppercase tracking-[0.14em] text-muted">{{ $item->read_minutes }} min read</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
