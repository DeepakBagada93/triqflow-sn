@extends('layouts.app')

@section('title', 'The Desk — AI automation news, teardowns and checklists | TriqFlow')
@section('meta_description', 'Dispatches, teardowns and production checklists for people shipping AI automation. Written by the TriqFlow editorial desk.')

@php
    $latestTitles = $posts->take(6)->pluck('title');
@endphp

@section('content')

    <header class="border-b border-rule">
        <div class="shell py-10 lg:py-14">
            <div class="grid gap-8 lg:grid-cols-[1.5fr_1fr] lg:items-end">
                <div class="min-w-0">
                    <p class="kicker text-accent">The desk</p>
                    <h1 class="mt-3 max-w-3xl font-display text-[2.6rem] leading-[0.96] tracking-[-0.02em] sm:text-5xl lg:text-6xl">
                        What shipped, what broke, what we rejected.
                    </h1>
                </div>

                <div class="lg:justify-self-end">
                    <p class="max-w-sm text-sm leading-relaxed text-ink-soft">
                        No press releases. Every dispatch starts from a workflow we ran, a benchmark we reproduced or a claim we could not verify.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="{{ route('feed') }}" class="chip">RSS feed</a>
                        <a href="{{ route('pages.subscribe') }}" class="chip">Get it by email</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Wire --}}
    <div class="border-b border-rule bg-ink text-paper">
        <div class="shell flex items-center gap-5 py-2.5">
            <span class="inline-flex shrink-0 items-center gap-1.5 bg-accent px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-white">
                <span class="size-1.5 rounded-full bg-white/90" aria-hidden="true"></span>
                Wire
            </span>

            <div class="no-scrollbar min-w-0 flex-1 overflow-hidden">
                <div class="ticker text-[10px] font-semibold uppercase tracking-[0.16em] text-paper/70">
                    @foreach ($latestTitles as $title)
                        <span class="whitespace-nowrap">{{ $title }} <span class="mx-3 text-accent-soft" aria-hidden="true">&bull;</span></span>
                    @endforeach
                    @foreach ($latestTitles as $title)
                        <span class="whitespace-nowrap" aria-hidden="true">{{ $title }} <span class="mx-3 text-accent-soft">&bull;</span></span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Featured --}}
    @if ($featured && $posts->onFirstPage() && $filters['kind'] === '' && $filters['q'] === '')
        <section class="shell py-10 lg:py-14">
            <article class="grid gap-8 border-b border-rule pb-12 lg:grid-cols-[1.25fr_1fr] lg:items-center lg:gap-12">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 kicker">
                        <span class="bg-accent px-2 py-1 text-white">{{ $featured->kindLabel() }}</span>
                        <span class="text-muted">{{ $featured->read_minutes }} min read</span>
                        <span class="text-rule" aria-hidden="true">/</span>
                        <time datetime="{{ $featured->published_at?->toDateString() }}" class="text-muted">
                            {{ $featured->published_at?->format('M j, Y') }}
                        </time>
                    </div>

                    <h2 class="mt-4 max-w-2xl font-display text-4xl leading-[0.98] tracking-[-0.02em] lg:text-5xl">
                        <a href="{{ route('news.show', $featured) }}" class="hover:text-accent">{{ $featured->title }}</a>
                    </h2>

                    <p class="mt-4 max-w-xl text-lg leading-relaxed text-ink-soft">
                        {{ $featured->deck }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-4 border-t border-rule pt-4 text-[11px] uppercase tracking-[0.14em] text-muted">
                        <span>{{ $featured->author?->name }}</span>
                        @if ($featured->listing)
                            <span class="text-rule" aria-hidden="true">/</span>
                            <a href="{{ route('listings.show', $featured->listing) }}" class="text-accent transition hover:text-ink">
                                {{ $featured->listing->title }}
                            </a>
                        @endif
                    </div>
                </div>

                <a href="{{ route('news.show', $featured) }}" class="group block overflow-hidden border border-rule bg-paper-deep p-8 lg:p-10" aria-hidden="true" tabindex="-1">
                    <p class="kicker text-accent">Editor&rsquo;s lead</p>
                    <p class="mt-6 font-display text-[clamp(2.5rem,5vw,4rem)] leading-[0.9] tracking-[-0.03em] text-ink transition group-hover:text-accent">
                        {{ $featured->kindLabel() }}<span class="text-accent">.</span>
                    </p>
                    <p class="mt-8 border-t border-rule pt-4 text-sm leading-relaxed text-ink-soft">
                        {{ \Illuminate\Support\Str::limit(strip_tags($featured->deck), 150) }}
                    </p>
                    <p class="mt-6 inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink">
                        Read the piece <span aria-hidden="true">&rarr;</span>
                    </p>
                </a>
            </article>
        </section>
    @endif

    {{-- Filters --}}
    <section class="border-b border-rule bg-paper-deep" aria-label="Filter dispatches">
        <div class="shell flex flex-wrap items-center justify-between gap-3 py-3">
            <div class="no-scrollbar flex items-center gap-2 overflow-x-auto">
                <a href="{{ route('news.index') }}" @class(['chip', 'is-active' => $filters['kind'] === ''])>
                    Everything
                </a>
                @foreach ($kinds as $key => $label)
                    <a href="{{ route('news.index', ['kind' => $key]) }}" @class(['chip', 'is-active' => $filters['kind'] === $key])>
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('news.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                @if ($filters['kind'] !== '')
                    <input type="hidden" name="kind" value="{{ $filters['kind'] }}">
                @endif
                <label for="desk-q" class="sr-only">Search the desk</label>
                <input id="desk-q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search dispatches…"
                    class="min-w-0 flex-1 border border-rule bg-white px-3 py-2 text-sm placeholder:text-muted focus:border-ink focus:outline-none sm:w-44 sm:flex-none">
                <button type="submit" class="shrink-0 border border-ink px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-ink transition hover:bg-ink hover:text-paper">
                    Go
                </button>
            </form>
        </div>
    </section>

    {{-- Feed --}}
    <section class="shell py-12 lg:py-16">
        @if ($posts->isEmpty())
            <div class="border border-rule bg-paper-deep px-6 py-16 text-center">
                <p class="kicker text-accent">Nothing filed</p>
                <h2 class="mt-3 font-display text-4xl leading-none">No dispatch matches that search.</h2>
                <a href="{{ route('news.index') }}" class="mt-6 inline-block bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Read everything
                </a>
            </div>
        @else
            <div class="divide-y divide-rule">
                @foreach ($posts as $index => $post)
                    @continue($featured && $post->is($featured) && $filters['kind'] === '' && $filters['q'] === '')

                    <article class="reveal grid gap-4 py-8 lg:grid-cols-[6rem_1fr_12rem] lg:gap-8">
                        <div class="hidden lg:block">
                            <p class="font-display text-4xl leading-none text-rule">
                                {{ str_pad((string) (($posts->currentPage() - 1) * $posts->perPage() + $index + 1), 2, '0', STR_PAD_LEFT) }}
                            </p>
                            <p class="mt-2 text-[10px] uppercase tracking-[0.16em] text-muted">{{ $post->kindLabel() }}</p>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[10px] uppercase tracking-[0.16em] text-muted lg:hidden">
                                <span class="text-accent">{{ $post->kindLabel() }}</span>
                                <span>{{ $post->read_minutes }} min</span>
                            </div>

                            <h2 class="mt-1 font-display text-[1.9rem] leading-[1.05] tracking-[-0.01em] lg:text-[2.2rem]">
                                <a href="{{ route('news.show', $post) }}" class="hover:text-accent">{{ $post->title }}</a>
                            </h2>

                            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-soft">
                                {{ $post->deck }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-[10px] uppercase tracking-[0.14em] text-muted">
                                <span>{{ $post->author?->name }}</span>
                                <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time>
                                @if ($post->listing)
                                    <a href="{{ route('listings.show', $post->listing) }}" class="text-accent transition hover:text-ink">
                                        Related listing
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="hidden lg:block">
                            <p class="text-[10px] uppercase tracking-[0.16em] text-muted">{{ $post->read_minutes }} min read</p>
                            <a href="{{ route('news.show', $post) }}" class="mt-3 inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink transition hover:text-accent">
                                Read <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-12 border-t border-rule pt-6">
                {{ $posts->links() }}
            </div>
        @endif
    </section>

@endsection
