@extends('layouts.app')

@section('title', 'The TriqFlow standard — how we review AI workflows | TriqFlow')
@section('meta_description', 'The review process behind every TriqFlow listing: what we run, what we reject, and how sellers get published.')
@section('canonical', route('pages.standards'))

@section('content')

    <header class="shell py-12 lg:py-16">
        <p class="kicker text-accent">The standard</p>

        <h1 class="mt-4 max-w-4xl font-display text-[2.7rem] leading-[0.95] tracking-[-0.02em] sm:text-6xl lg:text-7xl">
            If it doesn&rsquo;t survive a production week, it doesn&rsquo;t get a page.
        </h1>

        <div class="mt-8 grid gap-8 border-t border-rule pt-6 lg:grid-cols-[1.2fr_1fr]">
            <p class="max-w-2xl text-lg leading-relaxed text-ink-soft">
                Most AI marketplaces are upload forms with a payment button. TriqFlow is a desk: a human installs the thing, reads the code, runs the guide on a clean machine and writes down what broke.
            </p>

            <p class="max-w-md text-sm leading-relaxed text-muted lg:justify-self-end">
                That is slower than shipping everything. It is also the only reason a review here means anything.
            </p>
        </div>
    </header>

    <section class="border-y border-rule bg-paper-deep">
        <div class="shell py-12 lg:py-16">
            <h2 class="kicker text-muted">The five checks</h2>

            <ol class="mt-8 grid gap-px bg-rule sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    ['n' => '01', 'title' => 'It installs clean', 'copy' => 'Fresh environment, no undocumented steps, no missing credential list.'],
                    ['n' => '02', 'title' => 'It fails safely', 'copy' => 'Rate limits, empty results and bad input are handled — not silently swallowed.'],
                    ['n' => '03', 'title' => 'It is priced honestly', 'copy' => 'We calculate what it costs to run monthly before we quote a price.'],
                    ['n' => '04', 'title' => 'It says who should not buy it', 'copy' => 'Every listing carries editor’s notes on the case it is wrong for.'],
                    ['n' => '05', 'title' => 'It is still supported', 'copy' => 'Listings carry a last-verified date. Stale ones are archived, not left up.'],
                ] as $check)
                    <li class="bg-paper p-6">
                        <p class="font-display text-3xl leading-none text-rule">{{ $check['n'] }}</p>
                        <h3 class="mt-3 font-display text-xl leading-tight">{{ $check['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $check['copy'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="shell py-14 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="min-w-0">
                <h2 class="font-display text-4xl leading-none tracking-[-0.02em]">What we publish</h2>

                <div class="editorial mt-5">
                    <p>Three kinds of listing, and we label them plainly:</p>
                    <ul>
                        <li><strong>Paid products</strong> — a one-time purchase, a licence key, ten downloads, and a setup guide that works on a clean install.</li>
                        <li><strong>Free resources</strong> — open packs and rule sets we use ourselves. No email wall.</li>
                        <li><strong>Freemium</strong> — the free tier is genuinely usable, and the paid tier is named up front, not hidden behind a call.</li>
                    </ul>
                    <p>Every paid listing states what it costs to run, not just what it costs to buy. A ₹799 workflow that burns ₹4,000 of model credit a month is not a ₹799 decision.</p>
                </div>
            </div>

            <div id="sellers" class="min-w-0">
                <h2 class="font-display text-4xl leading-none tracking-[-0.02em]">If you want to sell here</h2>

                <div class="editorial mt-5">
                    <p>Send the actual artefact, not a landing page. We need the workflow JSON, the MCP server source, or the rule pack, plus a way to run it.</p>
                    <p>What gets a listing rejected:</p>
                    <ul>
                        <li>Thin wrappers around a public API with no added handling.</li>
                        <li>Guides that only work because of an undocumented local setup.</li>
                        <li>Anything that scrapes a platform in violation of its terms.</li>
                        <li>Fake reviews, bought upvotes, or invented install counts.</li>
                    </ul>
                    <p>Revenue share, payout schedule and the review window are agreed in writing before a listing goes live.</p>
                </div>

                <a href="mailto:hello@triqflow.com?subject=Publishing%20on%20TriqFlow" class="mt-6 inline-flex items-center gap-2 bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Pitch a listing
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <section class="border-t border-rule bg-ink text-paper">
        <div class="shell py-12 lg:py-16">
            <div class="grid gap-8 lg:grid-cols-[1.4fr_1fr] lg:items-center">
                <div>
                    <p class="kicker text-accent-soft">Corrections</p>
                    <h2 class="mt-3 max-w-xl font-display text-4xl leading-[1.05]">
                        When we get it wrong, the fix is public.
                    </h2>
                    <p class="mt-4 max-w-lg text-sm leading-relaxed text-paper/65">
                        Teardowns and listings carry a changelog. If a claim turns out to be unsupported, we correct it in place and note the date — we do not quietly edit a page and hope nobody saved it.
                    </p>
                </div>

                <a href="mailto:hello@triqflow.com?subject=Correction" class="justify-self-start border border-paper/30 px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] transition hover:bg-paper hover:text-ink lg:justify-self-end">
                    Report a correction
                </a>
            </div>
        </div>
    </section>

@endsection
