@extends('layouts.app')

@section('title', $listing->title.' — TriqFlow')
@section('meta_description', $listing->tagline ?? 'A curated listing on TriqFlow.')
@section('og_image', route('og.listing', $listing))
@section('twitter_card', 'summary_large_image')
@section('body_class', 'pb-20 lg:pb-0')

@section('schema')
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $listing->title,
            'description' => $listing->tagline,
            'category' => $listing->category?->name,
            'url' => route('listings.show', $listing),
            'brand' => ['@type' => 'Brand', 'name' => 'TriqFlow'],
            'offers' => $listing->isPaid() ? [
                '@type' => 'Offer',
                'price' => (string) $listing->price,
                'priceCurrency' => $listing->currency ?: 'INR',
                'availability' => 'https://schema.org/InStock',
                'url' => route('listings.show', $listing),
            ] : null,
            'aggregateRating' => $listing->reviews->isNotEmpty() ? [
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $listing->reviews->avg('rating'), 1),
                'reviewCount' => $listing->reviews->count(),
            ] : null,
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $listing->category?->name ?? 'Automation', 'item' => route('sections.show', 'automation')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $listing->title, 'item' => route('listings.show', $listing)],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')

    <div class="shell py-6">
        <nav aria-label="Breadcrumb" class="no-scrollbar flex items-center gap-2 overflow-x-auto text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">
            <a href="{{ route('home') }}" class="shrink-0 transition hover:text-ink">Home</a>
            <span class="text-rule" aria-hidden="true">/</span>
            <a href="{{ route('home') }}#categories" class="shrink-0 transition hover:text-ink">{{ $listing->category?->name }}</a>
            <span class="text-rule" aria-hidden="true">/</span>
            <span class="truncate text-ink">{{ $listing->title }}</span>
        </nav>
    </div>

    <article class="shell grid gap-12 pb-16 lg:grid-cols-12 lg:gap-0" data-history-meta="{{ $listing->category?->name }}">
        <div class="min-w-0 lg:col-span-8 lg:pr-12">
            <p class="kicker text-accent">
                {{ $listing->editorial_kicker ?? $listing->category?->name }}
            </p>

            <h1 data-history-title="{{ $listing->title }}" class="mt-3 max-w-3xl font-display text-4xl leading-[0.98] tracking-[-0.02em] sm:text-5xl lg:text-6xl">
                {{ $listing->title }}
            </h1>

            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-ink-soft sm:text-xl">
                {{ $listing->tagline }}
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-rule py-4 text-[11px] uppercase tracking-[0.14em] text-muted">
                <span>{{ $listing->user?->name }}</span>
                <span>{{ $listing->created_at->format('F j, Y') }}</span>
                <span>&uarr; {{ number_format($listing->upvotes_count) }} upvotes</span>
                <span>{{ number_format($listing->downloads_count) }} installs</span>
            </div>

            <x-cover :listing="$listing" label="{{ $listing->category?->name }}" class="mt-8 aspect-[16/9] max-h-[420px]" />

            @if ($listing->description)
                <div class="editorial mt-10">
                    {!! \Illuminate\Support\Str::markdown($listing->description) !!}
                </div>
            @endif

            @if ($listing->setup_guide)
                <section class="mt-12 border-t-2 border-ink pt-6">
                    <h2 class="font-display text-3xl leading-none">Setup guide</h2>
                    <div class="editorial mt-4">
                        {!! \Illuminate\Support\Str::markdown($listing->setup_guide) !!}
                    </div>
                </section>
            @endif

            @if ($listing->editor_notes)
                <section class="mt-12 border border-rule bg-paper-deep p-6">
                    <p class="kicker text-accent">Desk note</p>
                    <h2 class="mt-1 font-display text-2xl leading-none">Who should not buy this</h2>
                    <div class="editorial mt-3 text-sm text-ink-soft">
                        {!! \Illuminate\Support\Str::markdown($listing->editor_notes) !!}
                    </div>
                </section>
            @endif

            <section class="mt-12 border-t border-rule pt-6">
                <h2 class="kicker text-muted">Works with</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($listing->tech_stack ?? [] as $tech)
                        <span class="border border-rule bg-paper-deep px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-ink-soft">
                            {{ $tech }}
                        </span>
                    @endforeach
                </div>
            </section>

            <section class="mt-12 border-t border-rule pt-6">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 class="font-display text-3xl leading-none">Reader reviews</h2>
                    <span class="kicker text-muted">Verified purchases only</span>
                </div>

                @forelse ($listing->reviews as $review)
                    <div class="mt-6 border-t border-rule pt-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="min-w-0 text-sm font-medium">{{ $review->user?->name }}</p>
                            <p class="text-[11px] uppercase tracking-[0.14em] text-muted">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            </p>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="mt-4 max-w-lg text-sm leading-relaxed text-ink-soft">
                        No reviews yet. A review can only be published after a verified purchase &mdash; the desk would rather show nothing than a testimonial nobody earned.
                    </p>
                @endforelse
            </section>
        </div>

        {{-- Buy box --}}
        <aside class="min-w-0 lg:col-span-4">
            <div class="border border-rule bg-white p-6 lg:sticky lg:top-24">
                <div>
                    <p class="kicker text-muted">
                        {{ $listing->isPaid() ? 'One-time purchase' : 'Free resource' }}
                    </p>

                    <div class="mt-1 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <x-price :listing="$listing" class="font-display text-4xl leading-none" />

                        @if ($listing->compare_at_price && (float) $listing->compare_at_price > (float) $listing->price)
                            <span class="text-sm text-muted line-through">₹{{ number_format((float) $listing->compare_at_price, 0) }}</span>
                        @endif
                    </div>
                </div>

                @if ($listing->isPaid())
                    <button
                        type="button"
                        data-dialog-open="checkout-dialog"
                        class="mt-6 flex w-full items-center justify-center gap-2 bg-ink px-5 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent"
                    >
                        Buy for ₹{{ number_format((float) $listing->price, 0) }}
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                @elseif ($listing->external_url)
                    <a
                        href="{{ $listing->external_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-6 flex w-full items-center justify-center gap-2 bg-ink px-5 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent"
                    >
                        Visit the project
                        <span aria-hidden="true">&nearr;</span>
                    </a>
                @else
                    <button
                        type="button"
                        data-dialog-open="checkout-dialog"
                        class="mt-6 flex w-full items-center justify-center gap-2 bg-ink px-5 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent"
                    >
                        Request access
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                @endif

                <dl class="mt-6 space-y-3 border-t border-rule pt-5 text-sm">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted">Compatibility</dt>
                        <dd class="text-right font-medium">{{ $listing->compatibility_version ?? 'See guide' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted">Format</dt>
                        <dd class="text-right font-medium">{{ $listing->hasFile() ? 'ZIP · '.number_format((int) $listing->file_size_kb).' KB' : 'External resource' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted">Licence</dt>
                        <dd class="text-right font-medium">{{ $listing->isPaid() ? 'Single seat · 10 downloads' : 'Open / as published' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted">Updated</dt>
                        <dd class="text-right font-medium">{{ $listing->updated_at->format('M j, Y') }}</dd>
                    </div>
                    @if ($listing->cost_per_run)
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-muted">Cost / run</dt>
                            <dd class="text-right font-medium">{{ $listing->cost_per_run }}</dd>
                        </div>
                    @endif
                    @if ($listing->monthly_cost)
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-muted">Monthly API est.</dt>
                            <dd class="text-right font-medium">{{ $listing->monthly_cost }}</dd>
                        </div>
                    @endif
                </dl>

                <x-listing-actions :listing="$listing" class="mt-4" />

                <p class="mt-5 border-t border-rule pt-4 text-[11px] leading-relaxed text-muted">
                    Secure payments through Razorpay (INR) and Stripe (USD). Download links are signed and expire in 15 minutes.
                </p>
            </div>
        </aside>
    </article>

    @if ($dispatch)
        <section class="border-t border-rule">
            <div class="shell py-12 lg:py-14">
                <div class="grid gap-6 lg:grid-cols-[1fr_1.4fr] lg:items-center">
                    <div class="min-w-0">
                        <p class="kicker text-accent">The teardown</p>
                        <h2 class="mt-2 font-display text-3xl leading-none lg:text-4xl">
                            Before you buy, read the post-mortem.
                        </h2>
                    </div>

                    <a href="{{ $dispatch->url() }}" class="group flex min-w-0 items-start justify-between gap-4 border border-rule bg-white p-5 transition hover:border-ink sm:gap-6 sm:p-6">
                        <div class="min-w-0">
                            <p class="kicker text-[9px] text-muted">{{ $dispatch->kindLabel() }} &middot; {{ $dispatch->read_minutes }} min read</p>
                            <p class="mt-2 font-display text-2xl leading-tight group-hover:text-accent">{{ $dispatch->title }}</p>
                            <p class="mt-1 line-clamp-2 text-sm leading-relaxed text-ink-soft">{{ $dispatch->deck }}</p>
                        </div>
                        <span class="mt-1 shrink-0 text-muted transition group-hover:text-accent" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="border-t border-rule bg-paper-deep">
            <div class="shell py-14 lg:py-16">
                <div class="flex items-end justify-between gap-6 border-b-2 border-ink pb-4">
                    <h2 class="font-display text-3xl leading-none lg:text-4xl">On the same shelf</h2>
                    <a href="{{ route('sections.show', 'automation') }}" class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted transition hover:text-accent">
                        All listings &rarr;
                    </a>
                </div>

                <div class="mt-10 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-listing-card :listing="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Mobile purchase bar --}}
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-rule bg-paper/95 backdrop-blur-md lg:hidden">
        <div class="flex items-center justify-between gap-4 px-5 py-3">
            <div>
                <p class="kicker text-[9px] text-muted">{{ $listing->isPaid() ? 'One-time purchase' : 'Free resource' }}</p>
                <x-price :listing="$listing" class="font-display text-2xl leading-none" />
            </div>

            @if ($listing->isPaid())
                <button type="button" data-dialog-open="checkout-dialog" class="bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Buy now <span aria-hidden="true">&rarr;</span>
                </button>
            @elseif ($listing->external_url)
                <a href="{{ $listing->external_url }}" target="_blank" rel="noopener noreferrer" class="bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Visit <span aria-hidden="true">&nearr;</span>
                </a>
            @else
                <button type="button" data-dialog-open="checkout-dialog" class="bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Request <span aria-hidden="true">&rarr;</span>
                </button>
            @endif
        </div>
    </div>

    {{-- Purchase request dialog --}}
    <dialog
        id="checkout-dialog"
        data-dialog
        aria-labelledby="checkout-dialog-title"
        class="m-auto max-h-[90vh] w-[min(92vw,32rem)] overflow-y-auto border border-rule bg-paper p-0 text-ink"
    >
        <div class="border-b border-rule px-5 py-4 sm:px-6 sm:py-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="kicker text-accent">{{ $listing->isPaid() ? 'Order request' : 'Access request' }}</p>
                    <h2 id="checkout-dialog-title" class="mt-1 font-display text-3xl leading-none">
                        {{ $listing->isPaid() ? 'Complete your order' : 'Request access' }}
                    </h2>
                </div>

                <button type="button" data-dialog-close aria-label="Close checkout" class="grid size-9 shrink-0 place-items-center border border-rule text-lg leading-none text-muted transition hover:border-ink hover:text-ink">
                    &times;
                </button>
            </div>
        </div>

        <form method="POST" action="{{ route('checkout.store', $listing) }}" class="px-5 py-4 sm:px-6 sm:py-5">
            @csrf

            <div class="flex items-center justify-between gap-4 border-b border-rule pb-3 text-sm">
                <span class="truncate font-medium">{{ $listing->title }}</span>
                <x-price :listing="$listing" class="shrink-0 font-medium" />
            </div>

            @if ($errors->any())
                <div class="mt-4 border border-accent/40 bg-accent/5 px-3 py-2 text-xs text-accent">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mt-4 space-y-3.5">
                <div>
                    <label for="checkout-name" class="kicker text-muted">Your name</label>
                    <input id="checkout-name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" required class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <div>
                    <label for="checkout-email" class="kicker text-muted">Delivery email</label>
                    <input id="checkout-email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" required class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <div>
                    <label for="checkout-method" class="kicker text-muted">Payment preference</label>
                    <select id="checkout-method" name="payment_method" class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">
                        @if ($listing->isPaid())
                            <option value="manual_upi">Manual UPI / Bank Transfer (INR)</option>
                            <option value="razorpay_link">Razorpay Payment Link (INR)</option>
                            <option value="stripe_invoice">Stripe Invoice (USD)</option>
                        @else
                            <option value="free_request">Free access request</option>
                        @endif
                    </select>
                </div>

                <label class="flex items-start gap-2.5 border border-rule bg-paper px-3 py-2.5 text-xs text-ink-soft">
                    <input type="checkbox" name="subscribe_newsletter" value="1" @checked(! $listing->isPaid() || old('subscribe_newsletter')) class="mt-0.5 accent-ink">
                    <span>
                        Subscribe me to the TriqFlow newsletter to get future free skills, workflows, and engineering teardowns.
                    </span>
                </label>

                <div>
                    <label for="checkout-notes" class="kicker text-muted">Notes (optional)</label>
                    <textarea id="checkout-notes" name="notes" rows="2" placeholder="Company GST, team size, or delivery notes" class="mt-1 w-full border border-rule bg-white px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none">{{ old('notes') }}</textarea>
                </div>
            </div>

            <button
                type="submit"
                class="mt-5 flex w-full items-center justify-center gap-2 bg-ink px-5 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent"
            >
                Submit order request
                <span aria-hidden="true">&rarr;</span>
            </button>

            <p class="mt-3 text-center text-[10px] uppercase tracking-[0.16em] text-muted">
                Manual verification &middot; Signed 15-min downloads
            </p>
        </form>
    </dialog>

@endsection
