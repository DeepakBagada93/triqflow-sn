<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Human-facing search page.
     */
    public function index(Request $request): View
    {
        $term = trim((string) $request->string('q'));

        $listings = collect();
        $posts = collect();

        if ($term !== '') {
            $listings = Listing::query()
                ->with('category')
                ->published()
                ->where(fn ($q) => $q
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('tagline', 'like', "%{$term}%")
                    ->orWhere('tech_stack', 'like', "%{$term}%"))
                ->orderByDesc('upvotes_count')
                ->limit(9)
                ->get();

            $posts = Post::query()
                ->with('author')
                ->published()
                ->where(fn ($q) => $q
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('deck', 'like', "%{$term}%")
                    ->orWhere('body', 'like', "%{$term}%"))
                ->latestFirst()
                ->limit(6)
                ->get();
        }

        return view('search.index', compact('term', 'listings', 'posts'));
    }

    /**
     * JSON feed that powers the ⌘K command palette.
     */
    public function json(Request $request): JsonResponse
    {
        $term = trim((string) $request->string('q'));

        if (mb_strlen($term) < 2) {
            return response()->json(['listings' => [], 'posts' => [], 'categories' => []]);
        }

        $listings = Listing::query()
            ->with('category')
            ->published()
            ->where(fn ($q) => $q
                ->where('title', 'like', "%{$term}%")
                ->orWhere('tagline', 'like', "%{$term}%")
                ->orWhere('tech_stack', 'like', "%{$term}%"))
            ->orderByDesc('upvotes_count')
            ->limit(6)
            ->get()
            ->map(fn (Listing $listing): array => [
                'title' => $listing->title,
                'url' => route('listings.show', $listing),
                'meta' => trim(($listing->category?->name ?? '').' · '.($listing->isPaid() ? '₹'.number_format((float) $listing->price) : 'Free'), ' ·'),
            ]);

        $posts = Post::query()
            ->published()
            ->where(fn ($q) => $q
                ->where('title', 'like', "%{$term}%")
                ->orWhere('deck', 'like', "%{$term}%"))
            ->latestFirst()
            ->limit(4)
            ->get()
            ->map(fn (Post $post): array => [
                'title' => $post->title,
                'url' => $post->url(),
                'meta' => $post->kindLabel().' · '.$post->read_minutes.' min read',
            ]);

        $categories = Category::query()
            ->where('name', 'like', "%{$term}%")
            ->limit(3)
            ->get()
            ->map(fn (Category $category): array => [
                'title' => $category->name,
                'url' => route('market.index', ['category' => $category->slug]),
                'meta' => 'Category',
            ]);

        return response()->json([
            'listings' => $listings,
            'posts' => $posts,
            'categories' => $categories,
        ]);
    }
}
