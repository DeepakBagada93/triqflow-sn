@extends('layouts.app')

@section('title', ($term !== '' ? '“'.$term.'” — search' : 'Search').' — TriqFlow')
@section('meta_description', 'Search the TriqFlow catalogue and the desk.')
@section('canonical', route('search.index'))

@section('content')

    <header class="border-b border-rule bg-paper-deep">
        <div class="shell py-10 lg:py-14">
            <p class="kicker text-accent">Search</p>
            <h1 class="mt-3 font-display text-4xl leading-none tracking-[-0.02em] lg:text-5xl">
                @if ($term !== '')
                    Results for &ldquo;{{ $term }}&rdquo;
                @else
                    What are you trying to build?
                @endif
            </h1>

            <form method="GET" action="{{ route('search.index') }}" class="mt-6 flex max-w-xl gap-2">
                <label for="search-q" class="sr-only">Search</label>
                <input id="search-q" type="search" name="q" value="{{ $term }}" autofocus placeholder="n8n, MCP, cold outreach, invoice…"
                    class="min-w-0 flex-1 border border-rule bg-white px-4 py-3 text-sm placeholder:text-muted focus:border-ink focus:outline-none">
                <button type="submit" class="bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Search
                </button>
            </form>

            <p class="mt-3 text-[11px] uppercase tracking-[0.14em] text-muted">
                Tip: press <kbd class="border border-rule px-1.5 py-0.5">&#8984;K</kbd> anywhere for instant search.
            </p>
        </div>
    </header>

    <section class="shell py-12 lg:py-16">
        @if ($term === '')
            <div class="grid gap-8 sm:grid-cols-3">
                @foreach ([
                    ['label' => 'Automation', 'copy' => 'n8n flows, Make scenarios and agent crews.', 'route' => 'sections.show', 'params' => ['automation']],
                    ['label' => 'Developer Tools', 'copy' => 'MCP servers, SDKs and repos.', 'route' => 'sections.show', 'params' => ['developer-tools']],
                    ['label' => 'AI News', 'copy' => 'Teardowns, roundups and primary-source analysis.', 'route' => 'sections.show', 'params' => ['ai-news']],
                ] as $entry)
                    <a href="{{ route($entry['route'], $entry['params']) }}" class="group border-t-2 border-ink pt-4">
                        <h2 class="font-display text-2xl leading-tight group-hover:text-accent">{{ $entry['label'] }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $entry['copy'] }}</p>
                    </a>
                @endforeach
            </div>
        @else
            @if ($listings->isEmpty() && $posts->isEmpty())
                <div class="border border-rule bg-paper-deep px-6 py-16 text-center">
                    <p class="kicker text-accent">No match</p>
                    <h2 class="mt-3 font-display text-4xl leading-none">Nothing on the shelf answers that.</h2>
                    <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed text-ink-soft">
                        We would rather show nothing than pad a result page. Try a stack name, or ask the desk to commission it.
                    </p>
                    <a href="mailto:hello@triqflow.com?subject=Listing%20request" class="mt-6 inline-block bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Request it
                    </a>
                </div>
            @endif

            @if ($listings->isNotEmpty())
                <div>
                    <h2 class="kicker border-b border-rule pb-3 text-muted">Listings · {{ $listings->count() }}</h2>

                    <div class="mt-8 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($listings as $listing)
                            <x-listing-card :listing="$listing" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($posts->isNotEmpty())
                <div class="mt-14">
                    <h2 class="kicker border-b border-rule pb-3 text-muted">From the desk · {{ $posts->count() }}</h2>

                    @php
                        $highlight = function (?string $text) use ($term): string {
                            $escaped = e((string) $text);
                            if ($term === '') {
                                return $escaped;
                            }

                            return (string) preg_replace(
                                '/('.preg_quote(e($term), '/').')/i',
                                '<mark class="bg-accent-soft font-semibold text-ink">$1</mark>',
                                $escaped
                            );
                        };
                    @endphp

                    <div class="divide-y divide-rule">
                        @foreach ($posts as $post)
                            <article class="flex flex-wrap items-baseline justify-between gap-4 py-6">
                                <div class="min-w-0">
                                    <p class="kicker text-accent">{{ $post->kindLabel() }}</p>
                                    <h3 class="mt-1 font-display text-2xl leading-tight">
                                        <a href="{{ $post->url() }}" class="hover:text-accent">{!! $highlight($post->title) !!}</a>
                                    </h3>
                                    <p class="mt-1 line-clamp-1 text-sm text-ink-soft">{!! $highlight($post->deck) !!}</p>
                                </div>

                                <span class="shrink-0 text-[10px] uppercase tracking-[0.14em] text-muted">{{ $post->read_minutes }} min</span>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </section>

@endsection
