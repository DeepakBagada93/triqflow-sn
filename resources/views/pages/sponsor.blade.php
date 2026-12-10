@extends('layouts.app')

@section('title', 'Sponsor the desk — partner with TriqFlow')
@section('meta_description', 'Reach the people who actually deploy AI automation. Sponsorship tiers, what is allowed, and what we will never run.')
@section('canonical', route('pages.sponsor'))

@section('content')

    <header class="shell py-12 lg:py-16">
        <p class="kicker text-accent">Sponsorship</p>

        <div class="mt-4 grid gap-8 lg:grid-cols-[1.4fr_1fr] lg:items-end">
            <h1 class="max-w-3xl font-display text-[2.25rem] leading-[0.95] tracking-[-0.02em] sm:text-5xl lg:text-6xl">
                Reach the people who actually deploy.
            </h1>

            <p class="max-w-md text-sm leading-relaxed text-ink-soft lg:justify-self-end">
                TriqFlow readers are operators, not browsers. They install, break and ship. That is a smaller audience than a general AI newsletter, and a far more useful one.
            </p>
        </div>
    </header>

    <section class="border-y border-rule bg-paper-deep">
        <div class="shell grid grid-cols-2 gap-px bg-rule lg:grid-cols-4">
            @foreach ([
                ['label' => 'Curated listings', 'value' => \App\Models\Listing::published()->count()],
                ['label' => 'Upvotes cast', 'value' => (int) \App\Models\Listing::published()->sum('upvotes_count')],
                ['label' => 'Dispatches filed', 'value' => \App\Models\Post::published()->count()],
                ['label' => 'Categories covered', 'value' => \App\Models\Category::count()],
            ] as $stat)
                <div class="bg-paper-deep px-5 py-6">
                    <p class="kicker text-muted">{{ $stat['label'] }}</p>
                    <p class="mt-2 font-display text-4xl leading-none tabular-nums">{{ number_format($stat['value']) }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="shell py-14 lg:py-20">
        <div class="grid gap-px bg-rule lg:grid-cols-3">
            @foreach ([
                [
                    'tier' => 'The Wire',
                    'price' => '₹25,000',
                    'term' => 'per month',
                    'copy' => 'A single labelled line in the desk wire and the weekly briefing footer.',
                    'items' => ['One placement per issue', 'Text link, no banner', 'Monthly performance note'],
                    'featured' => false,
                ],
                [
                    'tier' => 'The Dispatch',
                    'price' => '₹60,000',
                    'term' => 'per month',
                    'copy' => 'A sponsored teardown, written by the desk, on a problem your product genuinely solves.',
                    'items' => ['One 1,200-word teardown', 'Editorial review of claims', 'Permanent archive entry', 'One listing credit'],
                    'featured' => true,
                ],
                [
                    'tier' => 'The Desk',
                    'price' => 'By conversation',
                    'term' => 'quarterly',
                    'copy' => 'Category partnership across the library, briefing and desk for a full quarter.',
                    'items' => ['Library category sponsor', 'Four briefing slots', 'Two teardowns', 'Quarterly readout'],
                    'featured' => false,
                ],
            ] as $tier)
                <div class="{{ $tier['featured'] ? 'bg-ink text-paper' : 'bg-paper' }} flex flex-col p-7">
                    <div class="flex items-baseline justify-between gap-3">
                        <h2 class="font-display text-2xl leading-none">{{ $tier['tier'] }}</h2>
                        @if ($tier['featured'])
                            <span class="bg-accent px-2 py-1 text-[9px] font-semibold uppercase tracking-[0.16em] text-white">Most booked</span>
                        @endif
                    </div>

                    <p class="mt-5 font-display text-4xl leading-none tabular-nums">{{ $tier['price'] }}</p>
                    <p class="mt-1 text-[10px] uppercase tracking-[0.16em] {{ $tier['featured'] ? 'text-paper/50' : 'text-muted' }}">{{ $tier['term'] }}</p>

                    <p class="mt-4 text-sm leading-relaxed {{ $tier['featured'] ? 'text-paper/70' : 'text-ink-soft' }}">{{ $tier['copy'] }}</p>

                    <ul class="mt-5 space-y-2 border-t {{ $tier['featured'] ? 'border-paper/20' : 'border-rule' }} pt-4 text-sm">
                        @foreach ($tier['items'] as $item)
                            <li class="flex gap-2 {{ $tier['featured'] ? 'text-paper/80' : 'text-ink-soft' }}">
                                <span class="text-accent" aria-hidden="true">&bull;</span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>

                    <a href="mailto:hello@triqflow.com?subject={{ rawurlencode('Sponsorship: '.$tier['tier']) }}"
                        class="mt-auto pt-6">
                        <span class="inline-flex w-full items-center justify-center gap-2 {{ $tier['featured'] ? 'bg-paper text-ink hover:bg-accent-soft' : 'bg-ink text-paper hover:bg-accent' }} px-4 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] transition">
                            Enquire
                            <span aria-hidden="true">&rarr;</span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="border-t border-rule">
        <div class="shell grid gap-10 py-14 lg:grid-cols-2 lg:gap-16 lg:py-20">
            <div>
                <h2 class="font-display text-4xl leading-none tracking-[-0.02em]">What we will never run</h2>

                <ul class="mt-6 space-y-4 text-sm leading-relaxed text-ink-soft">
                    @foreach ([
                        'Undisclosed ads. Every paid placement carries a visible sponsor label.',
                        'Pay-for-rating. Sponsorship never changes a listing score or a review.',
                        'Fake urgency, invented install counts, or “only 3 seats left”.',
                        'Sponsored claims we cannot reproduce on our own machine.',
                    ] as $rule)
                        <li class="flex gap-3 border-b border-rule pb-4">
                            <span class="text-accent" aria-hidden="true">&times;</span>
                            {{ $rule }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="font-display text-4xl leading-none tracking-[-0.02em]">Submit a sponsorship brief</h2>

                <p class="mt-4 text-sm leading-relaxed text-ink-soft">
                    Tell us what you built, which tier fits, and what we can verify on our own machine. We review every brief before scheduling.
                </p>

                @if (session('sponsor_status'))
                    <div class="mt-5 border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                        {{ session('sponsor_status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 border border-accent/40 bg-accent/5 px-4 py-3 text-sm text-accent">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('sponsor.store') }}" class="mt-6 space-y-4">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="sponsor-company" class="kicker text-muted">Company / Product</label>
                            <input id="sponsor-company" name="company_name" type="text" value="{{ old('company_name') }}" required class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                        </div>
                        <div>
                            <label for="sponsor-contact" class="kicker text-muted">Your name</label>
                            <input id="sponsor-contact" name="contact_name" type="text" value="{{ old('contact_name') }}" required class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="sponsor-email" class="kicker text-muted">Work email</label>
                            <input id="sponsor-email" name="contact_email" type="email" value="{{ old('contact_email') }}" required class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                        </div>
                        <div>
                            <label for="sponsor-tier" class="kicker text-muted">Tier</label>
                            <select id="sponsor-tier" name="tier" class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                                <option value="teardown" @selected(old('tier') === 'teardown')>Sponsored teardown</option>
                                <option value="issue_slot" @selected(old('tier') === 'issue_slot')>Issue slot</option>
                                <option value="annual_partner" @selected(old('tier') === 'annual_partner')>Annual partner</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="sponsor-url" class="kicker text-muted">Product URL</label>
                        <input id="sponsor-url" name="product_url" type="url" value="{{ old('product_url') }}" placeholder="https://" class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                    </div>

                    <div>
                        <label for="sponsor-pitch" class="kicker text-muted">What should we test?</label>
                        <textarea id="sponsor-pitch" name="pitch" rows="3" required placeholder="Repo/demo access, target stack, and claims to verify" class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">{{ old('pitch') }}</textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Submit brief
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

@endsection
