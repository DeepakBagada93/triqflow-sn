@props(['listing'])

@php
    $haystack = implode(' ', array_filter([
        $listing->title,
        $listing->tagline,
        $listing->category?->name,
        implode(' ', $listing->tech_stack ?? []),
        $listing->isPaid() ? 'paid' : 'free',
    ]));
@endphp

<article
    data-catalogue-card
    data-search="{{ $haystack }}"
    class="reveal group flex h-full flex-col"
>
    <a href="{{ route('listings.show', $listing) }}" class="block overflow-hidden" aria-label="{{ $listing->title }}">
        <x-cover :listing="$listing" class="aspect-[4/3] transition-transform duration-500 ease-out group-hover:scale-[1.02]" />
    </a>

    <div class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1 kicker">
        <span class="text-accent">{{ $listing->category?->name }}</span>
        <span class="text-rule" aria-hidden="true">/</span>
        <span class="text-muted">{{ $listing->editorial_kicker ?? ($listing->isPaid() ? 'Paid product' : 'Free resource') }}</span>
    </div>

    <h3 class="mt-2 font-display text-[1.65rem] leading-[1.05] tracking-[-0.01em]">
        <a href="{{ route('listings.show', $listing) }}" class="underline-offset-4 hover:text-accent hover:underline">
            {{ $listing->title }}
        </a>
    </h3>

    <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-soft">
        {{ $listing->tagline }}
    </p>

    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-[10px] uppercase tracking-[0.14em] text-muted">
        <span>&uarr; {{ number_format($listing->upvotes_count) }}</span>
        @if ($listing->downloads_count > 0)
            <span>{{ number_format($listing->downloads_count) }} installs</span>
        @endif
        @php
            $reviewerInitials = collect(explode(' ', (string) ($listing->user?->name ?? 'TF')))
                ->filter()
                ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                ->take(2)
                ->implode('');
        @endphp
        <span>Verified {{ $listing->updated_at->format('M j') }} &middot; {{ $reviewerInitials ?: 'TF' }}</span>
    </div>

    <div class="mt-4 flex items-center justify-between gap-3 border-t border-rule pt-3">
        <x-price :listing="$listing" class="font-semibold text-ink" />

        <x-listing-actions :listing="$listing" variant="compact" />
    </div>
</article>
