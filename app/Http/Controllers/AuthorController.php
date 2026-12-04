<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class AuthorController extends Controller
{
    /**
     * Author directory for E-E-A-T.
     */
    public function index(): View
    {
        $authors = User::query()
            ->whereNotNull('slug')
            ->where(function (Builder $query): void {
                $query->whereHas('posts', fn (Builder $q): Builder => $q->published())
                    ->orWhereIn('role', ['admin', 'creator']);
            })
            ->withCount(['posts' => fn (Builder $q): Builder => $q->published()])
            ->orderByDesc('posts_count')
            ->orderBy('name')
            ->get();

        return view('authors.index', compact('authors'));
    }

    /**
     * Individual author bio, credentials, and published work.
     */
    public function show(User $author): View
    {
        $posts = $author->posts()
            ->with(['listing'])
            ->published()
            ->latestFirst()
            ->paginate(12);

        $listings = $author->listings()
            ->with(['category'])
            ->published()
            ->orderByDesc('upvotes_count')
            ->limit(6)
            ->get();

        return view('authors.show', compact('author', 'posts', 'listings'));
    }
}
