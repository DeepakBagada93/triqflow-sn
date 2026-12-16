@extends('layouts.app')

@section('title', $meta['title'].' — TriqFlow')
@section('meta_description', $meta['description'])
@if (request()->hasAny(['kind', 'q', 'page']))
    @section('robots', 'noindex, follow')
@endif
@section('canonical', route('sections.show', $section))

@section('schema')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $meta['title'],
            'description' => $meta['description'],
            'url' => route('sections.show', $section),
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'TriqFlow',
                'url' => route('home'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')

    <section class="border-b border-rule py-12 lg:py-16">
        <div class="shell">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-end">
                <div class="min-w-0 lg:col-span-8">
                    <p class="kicker text-accent">{{ $meta['kicker'] }}</p>
                    <h1 class="mt-3 font-display text-4xl leading-[0.96] tracking-[-0.02em] sm:text-5xl lg:text-6xl">
                        {{ $meta['title'] }}
                    </h1>
                    <p class="mt-4 max-w-2xl text-lg leading-relaxed text-ink-soft">
                        {{ $meta['description'] }}
                    </p>
                </div>

                <div class="min-w-0 lg:col-span-4 lg:text-right">
                    <a href="{{ route('pages.newsletter') }}" class="inline-flex items-center gap-2 border border-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:bg-ink hover:text-paper">
                        Get weekly {{ \Illuminate\Support\Str::lower($meta['title']) }}
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            @if ($featured)
                <article class="mt-10 grid gap-6 border border-rule bg-paper-deep p-6 lg:grid-cols-12 lg:p-10">
                    @if ($featured->cover_image)
                        <a href="{{ $featured->url() }}" class="block overflow-hidden border border-rule bg-white lg:col-span-12">
                            <img src="{{ $featured->coverImageUrl() }}" alt="{{ $featured->cover_image_alt ?? $featured->title }}" class="aspect-[16/7] w-full object-cover" loading="eager">
                        </a>
                    @endif
                    <div class="min-w-0 lg:col-span-8">
                        <div class="flex flex-wrap items-center gap-3 kicker">
                            <span class="bg-accent px-2 py-0.5 text-white">Featured</span>
                            <span class="text-muted">{{ $featured->kindLabel() }}</span>
                            <span class="text-rule" aria-hidden="true">&middot;</span>
                            <span class="text-muted">{{ $featured->read_minutes }} min read</span>
                        </div>
                        <h2 class="mt-4 font-display text-3xl leading-[1.02] tracking-[-0.02em] sm:text-4xl">
                            <a href="{{ $featured->url() }}" class="hover:text-accent">{{ $featured->title }}</a>
                        </h2>
                        @if ($featured->deck)
                            <p class="mt-3 max-w-2xl text-base leading-relaxed text-ink-soft">{{ $featured->deck }}</p>
                        @endif
                    </div>

                    <div class="flex min-w-0 flex-col justify-between border-t border-rule pt-4 lg:col-span-4 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0">
                        <div class="text-xs text-muted">
                            <p class="font-medium text-ink">{{ $featured->author?->name ?? 'TriqFlow Editorial Desk' }}</p>
                            <p class="mt-1">{{ $featured->published_at?->format('F j, Y') }}</p>
                        </div>
                        <a href="{{ $featured->url() }}" class="mt-6 inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:text-accent">
                            Read article <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endif
        </div>
    </section>

    <section class="shell py-12 lg:py-16">
        <div class="flex flex-col gap-4 border-b border-rule pb-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('sections.show', $section) }}" @class(['chip', 'is-active' => $filters['kind'] === ''])>
                    All formats
                </a>
                @foreach ($kinds as $key => $label)
                    <a href="{{ route('sections.show', ['section' => $section, 'kind' => $key]) }}" @class(['chip', 'is-active' => $filters['kind'] === $key])>
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('sections.show', $section) }}" class="flex w-full items-center gap-2 sm:w-auto">
                @if ($filters['kind'] !== '')
                    <input type="hidden" name="kind" value="{{ $filters['kind'] }}">
                @endif
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Filter {{ \Illuminate\Support\Str::lower($meta['title']) }}..."
                    class="min-w-0 flex-1 border border-rule bg-white px-3 py-2 text-xs text-ink placeholder:text-muted focus:border-ink focus:outline-none sm:w-48 sm:flex-none"
                >
                <button type="submit" class="shrink-0 bg-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Filter
                </button>
            </form>
        </div>

        @if ($posts->isEmpty() && ($filters['kind'] !== '' || $filters['q'] !== '' || $featured === null))
            <div class="mt-10 border border-rule bg-white p-10 text-center">
                <p class="kicker text-muted">No articles yet in this filter</p>
                <p class="mt-2 font-display text-2xl">Explore all sections or reset your filter.</p>
                <a href="{{ route('sections.show', $section) }}" class="mt-6 inline-block bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Reset filters
                </a>
            </div>
        @elseif ($posts->isNotEmpty())
            <div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="flex flex-col justify-between border border-rule bg-white p-6 transition hover:border-ink">
                        <div>
                            @if ($post->cover_image)
                                <a href="{{ $post->url() }}" class="mb-4 block overflow-hidden border border-rule">
                                    <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->cover_image_alt ?? $post->title }}" class="aspect-[16/9] w-full object-cover transition duration-300 hover:scale-[1.02]" loading="lazy">
                                </a>
                            @endif
                            <div class="flex items-center justify-between gap-2 kicker text-muted">
                                <span class="text-accent">{{ $post->kindLabel() }}</span>
                                <span>{{ $post->read_minutes }} min</span>
                            </div>

                            <h3 class="mt-3 font-display text-2xl leading-[1.1] tracking-[-0.015em]">
                                <a href="{{ $post->url() }}" class="hover:text-accent">{{ $post->title }}</a>
                            </h3>

                            @if ($post->deck)
                                <p class="mt-3 text-sm leading-relaxed text-ink-soft">{{ $post->deck }}</p>
                            @endif
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-rule pt-4 text-[11px] text-muted">
                            <span>{{ $post->author?->name ?? 'TriqFlow Desk' }}</span>
                            <time datetime="{{ $post->published_at?->toDateString() }}">
                                {{ $post->published_at?->format('M j, Y') }}
                            </time>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    </section>

    @if ($listings->isNotEmpty())
        <section class="border-t border-rule bg-paper-deep py-12 lg:py-16">
            <div class="shell">
                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-rule pb-4">
                    <div>
                        <p class="kicker text-accent">Curated Directory &amp; Packs</p>
                        <h2 class="mt-1 font-display text-3xl tracking-[-0.02em]">
                            Vetted tools &amp; blueprints in {{ $meta['title'] }}
                        </h2>
                    </div>
                    <a href="{{ route('market.index') }}" class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:text-accent">
                        Browse full catalogue &rarr;
                    </a>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($listings as $listing)
                        <a href="{{ route('listings.show', $listing) }}" class="group flex flex-col justify-between border border-rule bg-white p-6 transition hover:border-ink">
                            <div>
                                <div class="flex items-center justify-between gap-2 kicker text-muted">
                                    <span>{{ $listing->category?->name ?? 'Curated' }}</span>
                                    <x-price :listing="$listing" class="text-ink" />
                                </div>
                                <h3 class="mt-3 font-display text-2xl leading-tight group-hover:text-accent">{{ $listing->title }}</h3>
                                <p class="mt-2 text-sm text-ink-soft">{{ $listing->tagline }}</p>
                            </div>
                            <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">
                                Inspect listing &rarr;
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
