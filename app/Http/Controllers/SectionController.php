<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SectionController extends Controller
{
    /**
     * Metadata for each top-level editorial section.
     *
     * @var array<string, array{title: string, kicker: string, description: string, listing_surface: ?string}>
     */
    public const SECTION_META = [
        'ai-news' => [
            'title' => 'AI News & Intelligence',
            'kicker' => 'Pillar 01 · AI Intelligence',
            'description' => 'Breaking model releases, infrastructure shifts, weekly AI roundups, and primary-source industry analysis.',
            'listing_surface' => null,
        ],
        'ai-agents' => [
            'title' => 'AI Agents & Engineering',
            'kicker' => 'Pillar 02 · AI Agents & Engineering',
            'description' => 'Harness engineering, agent memory systems, multi-agent orchestration, production RAG, and vetted agent packs.',
            'listing_surface' => 'agents',
        ],
        'automation' => [
            'title' => 'AI Automation & Workflows',
            'kicker' => 'Pillar 03 · AI Automation & Workflows',
            'description' => 'Practical n8n blueprints, API orchestration, lead-gen pipelines, and production-ready workflow templates.',
            'listing_surface' => 'workflows',
        ],
        'developer-tools' => [
            'title' => 'AI Developer Tools',
            'kicker' => 'Pillar 04 · AI Developer Tools',
            'description' => 'MCP servers, inference APIs, SDKs, coding agents, and open-source AI repository reviews.',
            'listing_surface' => 'mcp',
        ],
        'tutorials' => [
            'title' => 'Tutorials & Implementation Guides',
            'kicker' => 'Cross-Pillar · Step-by-Step Guides',
            'description' => 'Hands-on implementation guides for building agents, MCP servers, and production automation pipelines.',
            'listing_surface' => null,
        ],
        'research' => [
            'title' => 'Research, Benchmarks & Case Studies',
            'kicker' => 'Pillar 05 · AI Experiments & Case Studies',
            'description' => 'Original, reproducible experiments, inference cost comparisons, and production implementation diaries.',
            'listing_surface' => null,
        ],
    ];

    /**
     * Render a top-level section hub.
     */
    public function show(Request $request, string $section): View
    {
        abort_unless(array_key_exists($section, self::SECTION_META), 404);

        $meta = self::SECTION_META[$section];
        $kind = (string) $request->string('kind');
        $search = trim((string) $request->string('q'));

        $featured = Post::query()
            ->with(['author', 'listing'])
            ->published()
            ->inSection($section)
            ->orderByDesc('is_featured')
            ->latestFirst()
            ->first();

        $posts = Post::query()
            ->with(['author', 'listing'])
            ->published()
            ->inSection($section)
            ->when($kind === '' && $search === '' && $featured !== null, fn (Builder $q): Builder => $q->whereKeyNot($featured->getKey()))
            ->when($kind !== '', fn (Builder $q): Builder => $q->ofKind($kind))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->where(fn (Builder $inner) => $inner
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('deck', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%"));
            })
            ->latestFirst()
            ->paginate(9)
            ->withQueryString();

        $listings = collect();
        if ($meta['listing_surface'] !== null) {
            $listings = $this->surfaceListings($meta['listing_surface']);
        }

        return view('sections.show', [
            'section' => $section,
            'meta' => $meta,
            'posts' => $posts,
            'featured' => $featured,
            'listings' => $listings,
            'kinds' => Post::KINDS,
            'filters' => ['kind' => $kind, 'q' => $search],
        ]);
    }

    /**
     * Fetch top published listings associated with a pillar surface.
     */
    private function surfaceListings(string $surface)
    {
        return Listing::query()
            ->with(['category', 'user'])
            ->published()
            ->when($surface === 'workflows', function (Builder $q): void {
                $q->whereHas('category', fn (Builder $c) => $c->whereIn('slug', ['n8n-workflows', 'make-scenarios', 'automation-packs']));
            })
            ->when($surface === 'mcp', function (Builder $q): void {
                $q->whereHas('category', fn (Builder $c) => $c->whereIn('slug', ['mcp-servers', 'claude-rules', 'cursor-skillmd']));
            })
            ->when($surface === 'agents', function (Builder $q): void {
                $q->whereHas('category', fn (Builder $c) => $c->whereIn('slug', ['ai-agents', 'multi-agent-packs']));
            })
            ->orderByDesc('upvotes_count')
            ->limit(6)
            ->get();
    }
}
