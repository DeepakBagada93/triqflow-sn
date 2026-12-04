@props(['listing', 'label' => null])

@php
    $palettes = [
        ['#1b1230', '#5b21b6', '#c4b5fd'],
        ['#0f1f24', '#0f766e', '#99f6e4'],
        ['#241708', '#b45309', '#fcd9a5'],
        ['#1d1220', '#9d174d', '#fbcfe8'],
    ];

    $palette = $palettes[abs(crc32((string) $listing->slug)) % count($palettes)];

    // Platform names make repetitive covers ("n8n", "MCP" on half the grid),
    // so prefer the first stack-specific tool and fall back to the platform.
    $generic = ['n8n', 'make', 'mcp', 'claude', 'cursor', 'markdown', 'php'];
    $techStack = $listing->tech_stack ?? [];
    $specific = collect($techStack)->first(fn (string $tech): bool => ! in_array(strtolower($tech), $generic, true));

    $word = (string) ($specific ?? $techStack[0] ?? 'AI');
@endphp

<div
    {{ $attributes->class(['cover relative overflow-hidden']) }}
    style="--art-a: {{ $palette[0] }}; --art-b: {{ $palette[1] }}; --art-glow: {{ $palette[2] }};"
>
    <div class="relative z-10 flex h-full flex-col justify-between gap-6 p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4 text-[9px] font-semibold uppercase tracking-[0.22em] text-white/65">
            <span class="truncate">{{ $label ?? $listing->category?->name ?? 'Listing' }}</span>
            <span class="shrink-0">{{ $listing->isPaid() ? 'Paid' : 'Free' }}</span>
        </div>

        <p class="font-display text-[clamp(2.75rem,10vw,7rem)] leading-[0.8] tracking-[-0.04em] text-white/95">
            {{ \Illuminate\Support\Str::limit($word, 9, '') }}
        </p>

        <div class="flex items-end justify-between gap-3">
            <div class="flex flex-wrap gap-1.5">
                @foreach (array_slice($listing->tech_stack ?? [], 0, 3) as $tech)
                    <span class="border border-white/25 px-2 py-0.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/80">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>

            <span class="shrink-0 text-[10px] font-semibold uppercase tracking-[0.14em] text-white/75">
                &uarr; {{ number_format($listing->upvotes_count) }}
            </span>
        </div>
    </div>
</div>
