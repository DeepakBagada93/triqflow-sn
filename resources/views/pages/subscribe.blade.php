@extends('layouts.app')

@section('title', 'Subscribe — the TriqFlow briefing')
@section('meta_description', 'One email every Tuesday: what we tested, what we rejected, and the workflows readers actually kept.')
@section('canonical', route('pages.newsletter'))

@section('content')

    <header class="border-b border-rule">
        <div class="shell py-12 lg:py-16">
            <div class="grid gap-10 lg:grid-cols-[1.3fr_1fr] lg:items-end">
                <div>
                    <p class="kicker text-accent">The briefing</p>
                    <h1 class="mt-3 max-w-2xl font-display text-[2.7rem] leading-[0.95] tracking-[-0.02em] sm:text-6xl">
                        One email. Every Tuesday. No theatre.
                    </h1>
                    <p class="mt-5 max-w-lg text-lg leading-relaxed text-ink-soft">
                        What we tested this week, what broke, and the one workflow our readers actually kept running. Written by the same desk that reviews the listings.
                    </p>
                </div>

                <div class="lg:justify-self-end">
                    <form method="POST" action="{{ route('newsletter.store') }}" class="w-full max-w-sm space-y-2">
                        @csrf
                        <input type="hidden" name="source" value="subscribe-page">
                        <label for="subscribe-email" class="kicker block text-muted">Your email</label>
                        <input id="subscribe-email" type="email" name="email" required autocomplete="email" placeholder="you@company.com"
                            class="w-full border border-ink bg-white px-4 py-3.5 text-sm placeholder:text-muted focus:border-accent focus:outline-none">
                        <button type="submit" class="w-full bg-ink px-4 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                            Join the list
                        </button>
                    </form>

                    @if (session('newsletter_status'))
                        <p class="mt-3 text-sm text-accent">{{ session('newsletter_status') }}</p>
                    @endif

                    @error('email')
                        <p class="mt-3 text-sm text-accent">{{ $message }}</p>
                    @enderror

                    <p class="mt-3 text-[10px] uppercase tracking-[0.14em] text-muted">Unsubscribe in one click. No list selling.</p>
                </div>
            </div>
        </div>
    </header>

    <section class="shell py-14 lg:py-20">
        <div class="grid gap-px bg-rule lg:grid-cols-2">
            <div class="bg-paper p-7 lg:p-10">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="font-display text-3xl leading-none">The briefing</h2>
                    <span class="kicker text-muted">Free</span>
                </div>

                <p class="mt-4 text-sm leading-relaxed text-ink-soft">
                    The weekly edit. Every listing gets a one-line verdict, every dispatch gets a link, and nothing is padded to fill the send.
                </p>

                <ul class="mt-6 space-y-3 border-t border-rule pt-5 text-sm text-ink-soft">
                    @foreach (['Tuesday dispatch, 700 words max', 'New listings before they hit the homepage', 'One rejected item per issue, and why', 'The reader-kept workflow of the week'] as $item)
                        <li class="flex gap-3">
                            <span class="text-accent" aria-hidden="true">&bull;</span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-ink p-7 text-paper lg:p-10">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="font-display text-3xl leading-none">The desk</h2>
                    <span class="kicker text-paper/50">₹499 / month</span>
                </div>

                <p class="mt-4 text-sm leading-relaxed text-paper/70">
                    For teams running these in production. Same briefing, plus the working files, the cost sheets and the failure logs.
                </p>

                <ul class="mt-6 space-y-3 border-t border-paper/20 pt-5 text-sm text-paper/80">
                    @foreach ([
                        'Everything in the free briefing',
                        'Monthly cost-per-task worksheet',
                        'Full failure logs from every listing review',
                        'Priority answers on the MCP and n8n threads',
                    ] as $item)
                        <li class="flex gap-3">
                            <span class="text-accent-soft" aria-hidden="true">&bull;</span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>

                <a href="mailto:hello@triqflow.com?subject=Desk%20subscription%20waitlist" class="mt-8 inline-flex w-full items-center justify-center gap-2 border border-paper/30 px-4 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] transition hover:bg-paper hover:text-ink">
                    Join the waitlist
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <p class="mt-3 text-center text-[10px] uppercase tracking-[0.14em] text-paper/40">
                    Billing opens once the desk tier leaves beta.
                </p>
            </div>
        </div>
    </section>

    <section class="border-t border-rule bg-paper-deep">
        <div class="shell py-12 lg:py-16">
            <div class="grid gap-8 lg:grid-cols-[1fr_1.4fr]">
                <h2 class="font-display text-4xl leading-none tracking-[-0.02em]">A sample issue</h2>

                <div class="border-l-2 border-accent pl-6">
                    <p class="kicker text-muted">Issue 014 &middot; Tuesday</p>
                    <p class="mt-3 font-display text-2xl leading-tight">
                        &ldquo;We spent a week trying to make an MCP server remember things. It does not, and the docs imply it might.&rdquo;
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                        Three listings reviewed, one rejected for a hard-coded API key in the setup guide, and a cost table for the Groq-versus-OpenAI decision that keeps coming up in the replies.
                    </p>
                    <a href="{{ route('sections.show', 'ai-news') }}" class="mt-4 inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:text-accent">
                        Read the desk instead
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            @if (isset($recentDispatches) && $recentDispatches->isNotEmpty())
                <div class="mt-12 border-t border-rule pt-10">
                    <p class="kicker text-muted">Recent Dispatches Covered in the Briefing</p>
                    <div class="mt-6 grid gap-6 md:grid-cols-2">
                        @foreach ($recentDispatches as $dispatch)
                            <article class="border border-rule bg-white p-5">
                                <p class="kicker text-accent">{{ $dispatch->sectionLabel() }} &middot; {{ $dispatch->read_minutes }} min read</p>
                                <h3 class="mt-2 font-display text-xl leading-snug">
                                    <a href="{{ $dispatch->url() }}" class="hover:text-accent">{{ $dispatch->title }}</a>
                                </h3>
                                @if ($dispatch->deck)
                                    <p class="mt-2 text-sm text-ink-soft">{{ $dispatch->deck }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
