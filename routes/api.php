<?php

declare(strict_types=1);

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Upvote;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TriqFlow API Routes
|--------------------------------------------------------------------------
*/

// ─── Public: Listings & Directory ────────────────────────────────────────────

Route::prefix('v1')->group(function (): void {

    // Listings index with optional filters
    Route::get('/listings', function (Request $request) {
        $query = Listing::with(['category', 'user'])
            ->published()
            ->when($request->type, fn ($q) => $q->where('listing_type', $request->type))
            ->when($request->category, fn ($q) => $q->where('category_id', $request->category))
            ->when($request->tech, fn ($q) => $q->whereJsonContains('tech_stack', $request->tech))
            ->when($request->search, fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->orderByDesc('upvotes_count')
            ->paginate(24);

        return response()->json($query);
    });

    Route::get('/listings/{listing:slug}', function (Listing $listing) {
        $listing->load(['category', 'user', 'reviews.user']);

        return response()->json($listing);
    });

    Route::get('/categories', function () {
        return response()->json(Category::orderBy('sort_order')->get());
    });

    // ─── Authenticated Buyer Routes ───────────────────────────────────────────

    Route::middleware('auth:sanctum')->group(function (): void {

        // Upvote toggle
        Route::post('/listings/{listing}/upvote', function (Request $request, Listing $listing) {
            $user = $request->user();

            $existing = Upvote::where('user_id', $user->id)
                ->where('listing_id', $listing->id)
                ->first();

            if ($existing) {
                $existing->delete();
                $listing->decrement('upvotes_count');

                return response()->json(['upvoted' => false, 'count' => $listing->upvotes_count]);
            }

            Upvote::create(['user_id' => $user->id, 'listing_id' => $listing->id]);
            $listing->increment('upvotes_count');

            return response()->json(['upvoted' => true, 'count' => $listing->upvotes_count]);
        });

        // My orders
        Route::get('/orders', function (Request $request) {
            $orders = $request->user()
                ->orders()
                ->with('items.listing')
                ->latest()
                ->paginate(10);

            return response()->json($orders);
        });

        // Generate a 15-min signed download URL
        Route::get('/orders/items/{orderItem}/download-link', [DownloadController::class, 'generateLink'])
            ->name('download.link');

        // Payment: Razorpay (INR)
        Route::post('/checkout/razorpay', [PaymentController::class, 'createRazorpayOrder'])
            ->name('checkout.razorpay');

        // Payment: Stripe (USD)
        Route::post('/checkout/stripe', [PaymentController::class, 'createStripeSession'])
            ->name('checkout.stripe');
    });
});

// ─── Webhooks (CSRF exempt, public) ──────────────────────────────────────────

Route::prefix('webhooks')->withoutMiddleware([VerifyCsrfToken::class])->group(function (): void {
    Route::post('/razorpay', [WebhookController::class, 'razorpay'])->name('webhooks.razorpay');
    Route::post('/stripe', [WebhookController::class, 'stripe'])->name('webhooks.stripe');
});
