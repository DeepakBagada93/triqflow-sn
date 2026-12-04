<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    /**
     * Surfaces that reuse the same index with a pre-applied filter.
     *
     * @var array<string, array{title: string, deck: string, kicker: string}>
     */
    private const SURFACES = [
        'workflows' => [
            'kicker' => 'The library',
            'title' => 'Every workflow we would install ourselves',
            'deck' => 'n8n flows, Make scenarios, agent crews and rule packs — each one opened, run and signed off before it earned a page.',
        ],
        'mcp' => [
            'kicker' => 'The MCP directory',
            'title' => 'Servers that give an agent hands',
            'deck' => 'Every connector here has been wired into a real client. Scopes, blast radius and setup time are documented, not guessed.',
        ],
        'agents' => [
            'kicker' => 'AI Agents',
            'title' => 'Production AI agent & multi-agent packs',
            'deck' => 'Verified single-agent and multi-agent systems with real cost-per-run benchmarks, retry logic, and failure guardrails.',
        ],
        'skills' => [
            'kicker' => 'Skills & Rules',
            'title' => 'Claude Rules, Cursor SKILL.md & agent instructions',
            'deck' => 'Drop-in coding rules, deterministic agent skills, and prompt frameworks tested on real production repositories.',
        ],
        'directory' => [
            'kicker' => 'Free directory',
            'title' => 'Open, free, and worth your afternoon',
            'deck' => 'The rule packs and servers we use ourselves. No paywall, no email wall, no “book a demo”.',
        ],
    ];

    /**
     * Browse the catalogue with server-rendered filters.
     */
    public function index(Request $request, string $surface = 'workflows'): View
    {
        abort_unless(isset(self::SURFACES[$surface]), 404);

        $meta = self::SURFACES[$surface];

        $query = Listing::query()
            ->with(['category', 'user'])
            ->published();

        match ($surface) {
            'mcp' => $query->whereHas('category', fn (Builder $q): Builder => $q->where('slug', 'mcp-servers')),
            'agents' => $query->whereHas('category', fn (Builder $q): Builder => $q->whereIn('slug', ['ai-agent-packs', 'multi-agent-packs'])),
            'skills' => $query->whereHas('category', fn (Builder $q): Builder => $q->whereIn('slug', ['claude-rules', 'cursor-skillmd'])),
            'directory' => $query->directory(),
            default => $query,
        };

        $query = $this->applyFilters($query, $request);

        $listings = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->withCount(['listings' => fn (Builder $q): Builder => $q->published()])
            ->orderBy('sort_order')
            ->get();

        $technologies = Listing::query()
            ->published()
            ->pluck('tech_stack')
            ->flatten()
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('listings.index', [
            'surface' => $surface,
            'meta' => $meta,
            'listings' => $listings,
            'categories' => $categories,
            'technologies' => $technologies,
            'filters' => [
                'q' => (string) $request->string('q'),
                'category' => (string) $request->string('category'),
                'tech' => (string) $request->string('tech'),
                'type' => (string) $request->string('type'),
                'sort' => (string) $request->string('sort', 'latest'),
            ],
        ]);
    }

    /**
     * Show a published listing as an editorial article.
     */
    public function show(Listing $listing): View
    {
        abort_unless($listing->status === 'published', 404);

        $listing->load(['category', 'user', 'reviews.user']);

        $related = Listing::query()
            ->with(['category', 'user'])
            ->published()
            ->whereKeyNot($listing->getKey())
            ->orderByRaw('category_id = ? DESC', [$listing->category_id])
            ->orderByDesc('upvotes_count')
            ->limit(3)
            ->get();

        $dispatch = $listing->posts()
            ->published()
            ->latestFirst()
            ->first();

        return view('listings.show', compact('listing', 'related', 'dispatch'));
    }

    /**
     * Apply the shareable URL filters.
     */
    private function applyFilters(Builder $query, Request $request): Builder
    {
        $search = trim((string) $request->string('q'));

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('tech_stack', 'like', "%{$search}%");
            });
        }

        if ($category = (string) $request->string('category')) {
            $query->whereHas('category', fn (Builder $q): Builder => $q->where('slug', $category));
        }

        if ($tech = (string) $request->string('tech')) {
            $query->whereJsonContains('tech_stack', $tech);
        }

        match ((string) $request->string('type')) {
            'free' => $query->directory(),
            'paid' => $query->paid(),
            default => $query,
        };

        return match ((string) $request->string('sort', 'latest')) {
            'popular' => $query->orderByDesc('upvotes_count'),
            'installed' => $query->orderByDesc('downloads_count'),
            'price-low' => $query->orderBy('price'),
            'price-high' => $query->orderByDesc('price'),
            default => $query->orderByDesc('created_at'),
        };
    }
}
