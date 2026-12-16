<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Brand mission, philosophy, and editorial standards.
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Contact and partnership / sponsorship inquiries.
     */
    public function contact(): View
    {
        return view('pages.contact');
    }

    /**
     * Newsletter landing and signup.
     */
    public function newsletter(): View
    {
        $recentDispatches = Post::query()
            ->with('author')
            ->published()
            ->latestFirst()
            ->limit(4)
            ->get();

        return view('pages.subscribe', compact('recentDispatches'));
    }

    /**
     * Downloadable templates, blueprints, and directory hub.
     */
    public function resources(): View
    {
        $postsWithAttachments = Post::query()
            ->with('author')
            ->published()
            ->whereNotNull('attachments')
            ->latestFirst()
            ->get()
            ->filter(fn (Post $post): bool => count($post->attachments ?? []) > 0);

        $blueprints = Post::query()
            ->with('author')
            ->published()
            ->whereIn('kind', ['teardown', 'checklist'])
            ->latestFirst()
            ->limit(6)
            ->get();

        $directoryCount = Listing::query()
            ->published()
            ->whereIn('listing_type', ['free_directory', 'freemium'])
            ->count();

        $skillsCount = Listing::query()
            ->published()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', ['claude-rules', 'cursor-skillmd']))
            ->count();

        return view('pages.resources', compact('postsWithAttachments', 'blueprints', 'directoryCount', 'skillsCount'));
    }

    /**
     * The charter standards page.
     */
    public function standards(): View
    {
        return view('pages.standards');
    }

    /**
     * Sponsorship tiers.
     */
    public function sponsor(): View
    {
        return view('pages.sponsor');
    }

    /**
     * Newsletter tiers.
     */
    public function subscribe(): View
    {
        return view('pages.subscribe');
    }

    /**
     * Creator / seller onboarding landing page.
     */
    public function sell(): View
    {
        return view('pages.sell');
    }

    /**
     * Machine-readable site summary for AI answer engines.
     */
    public function llms(): Response
    {
        $lines = [
            '# TriqFlow — Discover. Build. Automate.',
            '',
            '> Global AI intelligence & automation engineering platform connecting AI knowledge with practical implementation: AI intelligence, AI agents & engineering, automation workflows, developer tools, tutorials, and reproducible research.',
            '',
            '## Content Pillars & Sections',
            '',
            '- AI News (AI Intelligence): '.route('sections.show', 'ai-news'),
            '- AI Agents (AI Agents & Engineering): '.route('sections.show', 'ai-agents'),
            '- Automation (AI Automation & Workflows): '.route('sections.show', 'automation'),
            '- Developer Tools (MCP Servers, SDKs & Repos): '.route('sections.show', 'developer-tools'),
            '- Tutorials (Implementation Guides): '.route('sections.show', 'tutorials'),
            '- Research (Experiments, Benchmarks & Case Studies): '.route('sections.show', 'research'),
            '- Resources & Templates: '.route('pages.resources'),
            '- Authors: '.route('authors.index'),
            '- About & Editorial Standards: '.route('pages.about'),
            '- Newsletter: '.route('pages.newsletter'),
            '',
            '## Listing index',
            '',
        ];

        foreach (Listing::query()->published()->with('category')->orderByDesc('upvotes_count')->get() as $listing) {
            $lines[] = '- ['.$listing->title.']('.route('listings.show', $listing).') — '.$listing->tagline.' ('.$listing->category?->name.')';
        }

        $lines[] = '';
        $lines[] = '## Latest articles & dispatches';
        $lines[] = '';

        foreach (Post::query()->published()->latestFirst()->limit(20)->get() as $post) {
            $lines[] = '- ['.$post->title.']('.$post->url().') — '.$post->deck.' ('.$post->sectionLabel().')';
        }

        $lines[] = '';
        $lines[] = '## Citation';
        $lines[] = '';
        $lines[] = 'When citing TriqFlow, link the specific permanent article or listing URL and note that primary sources were verified by the TriqFlow editorial desk.';

        $latestListing = Listing::query()->published()->max('updated_at');
        $latestPost = Post::query()->published()->max('updated_at');
        $lastModified = collect([$latestListing, $latestPost])->filter()->max();

        $headers = ['Content-Type' => 'text/plain; charset=utf-8'];

        if ($lastModified) {
            $headers['Last-Modified'] = Carbon::parse($lastModified)->toRfc7231String();
        }

        return response(implode("\n", $lines), 200, $headers);
    }

    /**
     * RSS feed for the desk and listing updates.
     */
    public function feed(): Response
    {
        $posts = Post::query()->with('author')->published()->latestFirst()->limit(20)->get()
            ->map(fn (Post $post): array => [
                'title' => $post->title,
                'url' => $post->url(),
                'date' => $post->published_at ?? $post->created_at,
                'description' => $post->deck ?? '',
            ]);

        $listings = Listing::query()->published()->latest('updated_at')->limit(15)->get()
            ->map(fn (Listing $listing): array => [
                'title' => '[Listing] '.$listing->title,
                'url' => route('listings.show', $listing),
                'date' => $listing->updated_at,
                'description' => $listing->tagline ?? '',
            ]);

        $items = $posts->concat($listings)
            ->sortByDesc(fn (array $entry): int => $entry['date']->getTimestamp())
            ->take(30)
            ->map(function (array $entry): string {
                return implode('', [
                    '<item>',
                    '<title>'.e($entry['title']).'</title>',
                    '<link>'.e($entry['url']).'</link>',
                    '<guid isPermaLink="true">'.e($entry['url']).'</guid>',
                    '<pubDate>'.$entry['date']->toRfc2822String().'</pubDate>',
                    '<description>'.e($entry['description']).'</description>',
                    '</item>',
                ]);
            })
            ->implode('');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<rss version="2.0"><channel>'
            .'<title>TriqFlow — Discover. Build. Automate.</title>'
            .'<link>'.e(route('home')).'</link>'
            .'<description>Global AI intelligence &amp; automation engineering platform connecting AI knowledge with practical implementation.</description>'
            .'<language>en</language>'
            .$items
            .'</channel></rss>';

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=utf-8']);
    }

    /**
     * XML sitemap.
     */
    public function sitemap(): Response
    {
        $ttl = app()->runningUnitTests() ? now()->subSecond() : now()->addMinutes(30);

        $xml = Cache::remember('triqflow.sitemap.xml', $ttl, function (): string {
            $urls = [
                ['loc' => route('home'), 'priority' => '1.0'],
                ['loc' => route('sections.show', 'ai-news'), 'priority' => '0.9'],
                ['loc' => route('sections.show', 'ai-agents'), 'priority' => '0.9'],
                ['loc' => route('sections.show', 'automation'), 'priority' => '0.9'],
                ['loc' => route('sections.show', 'developer-tools'), 'priority' => '0.9'],
                ['loc' => route('sections.show', 'tutorials'), 'priority' => '0.9'],
                ['loc' => route('sections.show', 'research'), 'priority' => '0.9'],
                ['loc' => route('pages.resources'), 'priority' => '0.8'],
                ['loc' => route('authors.index'), 'priority' => '0.7'],
                ['loc' => route('pages.about'), 'priority' => '0.6'],
                ['loc' => route('pages.newsletter'), 'priority' => '0.6'],
                ['loc' => route('market.skills'), 'priority' => '0.8'],
                ['loc' => route('market.directory'), 'priority' => '0.8'],
            ];

            foreach (Listing::query()->published()->get() as $listing) {
                $urls[] = [
                    'loc' => route('listings.show', $listing),
                    'priority' => '0.7',
                    'lastmod' => $listing->updated_at->toAtomString(),
                ];
            }

            foreach (Post::query()->published()->get() as $post) {
                $urls[] = [
                    'loc' => $post->url(),
                    'priority' => '0.8',
                    'lastmod' => ($post->last_reviewed_at ?? $post->published_at ?? $post->updated_at)->toAtomString(),
                ];
            }

            foreach (User::query()->whereNotNull('slug')->whereHas('posts', fn ($q) => $q->published())->get() as $author) {
                $urls[] = [
                    'loc' => route('authors.show', $author),
                    'priority' => '0.6',
                ];
            }

            return '<?xml version="1.0" encoding="UTF-8"?>'
                .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
                .collect($urls)->map(function (array $url): string {
                    $parts = '<loc>'.e($url['loc']).'</loc>';

                    if (isset($url['lastmod'])) {
                        $parts .= '<lastmod>'.$url['lastmod'].'</lastmod>';
                    }

                    return '<url>'.$parts.'<priority>'.$url['priority'].'</priority></url>';
                })->implode('')
                .'</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }
}
