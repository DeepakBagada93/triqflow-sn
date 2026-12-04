@props(['listing'])

@php
    $symbol = $listing->currency === 'USD' ? '$' : '₹';
@endphp

<span {{ $attributes->class(['whitespace-nowrap tabular-nums']) }}>
    @if ($listing->isPaid())
        {{ $symbol }}{{ number_format((float) $listing->price, 0) }}
    @else
        Free
    @endif
</span>
