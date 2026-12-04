<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the editorial homepage.
     */
    public function __invoke(): View
    {
        $featured = $this->publishedListings()
            ->orderByDesc('is_featured')
            ->orderByDesc('upvotes_count')
            ->first();

        $popular = $this->publishedListings()
            ->when($featured, fn (Builder $query): Builder => $query->whereKeyNot($featured->getKey()))
            ->orderByDesc('upvotes_count')
            ->limit(5)
            ->get();

        $paidListings = $this->publishedListings()
            ->where('listing_type', 'paid_product')
            ->orderByDesc('upvotes_count')
            ->limit(3)
            ->get();

        $directory = $this->publishedListings()
            ->whereIn('listing_type', ['free_directory', 'freemium'])
            ->orderByDesc('upvotes_count')
            ->limit(5)
            ->get();

        $latest = $this->publishedListings()
            ->when($featured, fn (Builder $query): Builder => $query->whereKeyNot($featured->getKey()))
            ->latest()
            ->limit(3)
            ->get();

        $dispatches = Post::query()
            ->with(['author', 'listing'])
            ->published()
            ->latestFirst()
            ->limit(3)
            ->get();

        $wire = Post::query()
            ->published()
            ->latestFirst()
            ->limit(6)
            ->pluck('title');

        $categories = Category::query()
            ->withCount(['listings' => fn (Builder $query): Builder => $query->published()])
            ->orderBy('sort_order')
            ->get();

        $stats = [
            ['label' => 'Curated listings', 'value' => Listing::published()->count()],
            ['label' => 'Dispatches filed', 'value' => Post::published()->count()],
            ['label' => 'Upvotes cast', 'value' => (int) Listing::published()->sum('upvotes_count')],
            ['label' => 'Files delivered', 'value' => (int) Listing::published()->sum('downloads_count')],
        ];

        return view('home', compact(
            'featured',
            'popular',
            'paidListings',
            'directory',
            'latest',
            'dispatches',
            'wire',
            'categories',
            'stats',
        ));
    }

    /**
     * Base query for every storefront section.
     */
    private function publishedListings(): Builder
    {
        return Listing::query()
            ->with(['category', 'user'])
            ->published();
    }
}
