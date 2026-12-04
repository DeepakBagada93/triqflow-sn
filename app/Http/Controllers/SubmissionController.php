<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingSubmissionRequest;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    /**
     * Show the public / creator submission form for AI Agents, Workflows, MCPs, and Skills.
     */
    public function create(): View
    {
        $categories = Category::query()
            ->orderBy('sort_order')
            ->get();

        $mySubmissions = auth()->check()
            ? Listing::query()
                ->with('category')
                ->where('user_id', auth()->id())
                ->latest()
                ->limit(10)
                ->get()
            : collect();

        return view('submissions.create', compact('categories', 'mySubmissions'));
    }

    /**
     * Store a community or creator submission into the editorial review queue.
     */
    public function store(StoreListingSubmissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = $request->user();
        if (! $user) {
            $user = User::query()->where('email', $validated['submitter_email'])->first();

            if (! $user) {
                $user = User::create([
                    'name' => $validated['submitter_name'],
                    'email' => $validated['submitter_email'],
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'creator',
                ]);
            }
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug !== '' ? $baseSlug : 'listing';
        $candidate = $slug;
        $suffix = 1;

        while (Listing::query()->where('slug', $candidate)->exists()) {
            $candidate = "{$slug}-{$suffix}";
            $suffix++;
        }

        $techStack = collect(explode(',', (string) ($validated['tech_stack'] ?? '')))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();

        $isPaid = $validated['listing_type'] === 'paid_product';

        Listing::create([
            'user_id' => $user->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $candidate,
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
            'setup_guide' => $validated['setup_guide'],
            'listing_type' => $validated['listing_type'],
            'price' => $isPaid ? (float) ($validated['price'] ?? 0) : 0,
            'currency' => $validated['currency'],
            'tech_stack' => $techStack,
            'compatibility_version' => $validated['compatibility_version'] ?? null,
            'cost_per_run' => $validated['cost_per_run'] ?? null,
            'external_url' => $validated['external_url'] ?? null,
            'demo_video_url' => $validated['demo_video_url'] ?? null,
            'status' => 'pending_review',
        ]);

        return redirect()
            ->route('submissions.create')
            ->with('submission_status', 'Your submission is in the editorial review queue. Once verified by our desk, it will go live.');
    }
}
