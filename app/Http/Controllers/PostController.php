<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * The realtime desk index.
     */
    public function index(Request $request): View
    {
        $kind = (string) $request->string('kind');
        $search = trim((string) $request->string('q'));

        $posts = Post::query()
            ->with(['author', 'listing'])
            ->published()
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

        return view('news.index', [
            'posts' => $posts,
            'kinds' => Post::KINDS,
            'filters' => ['kind' => $kind, 'q' => $search],
            'featured' => Post::query()
                ->with(['author', 'listing'])
                ->published()
                ->where('is_featured', true)
                ->latestFirst()
                ->first(),
        ]);
    }

    /**
     * Read a single article at its permanent section-scoped URL.
     */
    public function show(string $section, Post $post): View|RedirectResponse
    {
        abort_unless($post->status === 'published', 404);

        if ($section !== $post->sectionSlug()) {
            return redirect()->to($post->url(), 301);
        }

        $post->load(['author', 'listing.category']);

        $related = Post::query()
            ->with(['author', 'listing'])
            ->published()
            ->whereKeyNot($post->getKey())
            ->orderByRaw('section = ? DESC', [$post->sectionSlug()])
            ->orderByRaw('kind = ? DESC', [$post->kind])
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('news.show', compact('post', 'related'));
    }

    /**
     * 301 redirect legacy /news/{slug} URLs to canonical /{section}/{slug}.
     */
    public function legacyRedirect(Post $post): RedirectResponse
    {
        abort_unless($post->status === 'published', 404);

        return redirect()->to($post->url(), 301);
    }
}
