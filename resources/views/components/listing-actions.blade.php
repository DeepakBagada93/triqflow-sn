@props(['listing', 'variant' => 'card'])

@php
    $payload = [
        'slug' => $listing->slug,
        'title' => $listing->title,
        'url' => route('listings.show', $listing),
        'price' => $listing->isPaid() ? ($listing->currency === 'USD' ? '$' : '₹').number_format((float) $listing->price).($listing->compare_at_price ? ' (was ₹'.number_format((float) $listing->compare_at_price).')' : '') : 'Free',
        'tech' => $listing->tech_stack ?? [],
        'category' => $listing->category?->name ?? 'Listing',
        'type' => $listing->isPaid() ? 'Paid product' : 'Free resource',
        'format' => $listing->hasFile() ? 'ZIP · '.number_format((int) $listing->file_size_kb).' KB' : 'External resource',
        'licence' => $listing->isPaid() ? 'Single seat · 10 downloads' : 'Open / as published',
        'updated' => $listing->updated_at->format('M j, Y'),
        'meta' => $listing->category?->name ?? '',
    ];

    $encoded = json_encode($payload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);

    $isCompact = $variant === 'compact';
@endphp

<div {{ $attributes->class(['flex items-center gap-2']) }}>
    <button
        type="button"
        data-save="{{ $listing->slug }}"
        data-save-payload="{{ $encoded }}"
        aria-pressed="false"
        aria-label="Save {{ $listing->title }}"
        @class([
            'group inline-flex items-center gap-1.5 border border-rule text-muted transition hover:border-ink hover:text-ink',
            'px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em]' => ! $isCompact,
            'size-9 justify-center' => $isCompact,
        ])
    >
        <svg width="13" height="13" viewBox="0 0 20 20" fill="none" class="save-icon" aria-hidden="true">
            <path d="M5 3.5h10v13l-5-3.4-5 3.4v-13Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
        </svg>
        <span data-save-label @if ($isCompact) class="sr-only" @endif>Save</span>
    </button>

    <button
        type="button"
        data-compare="{{ $listing->slug }}"
        data-compare-payload="{{ $encoded }}"
        aria-pressed="false"
        aria-label="Add {{ $listing->title }} to comparison"
        @class([
            'inline-flex items-center gap-1.5 border border-rule text-muted transition hover:border-ink hover:text-ink',
            'px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.14em]' => ! $isCompact,
            'size-9 justify-center' => $isCompact,
        ])
    >
        <svg width="13" height="13" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="M4 5h5M4 10h9M4 15h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M14 4v8m-3-3 3 3 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span @if ($isCompact) class="sr-only" @endif>Compare</span>
    </button>
</div>
