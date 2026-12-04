<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Secure file delivery for paid digital products.
 *
 * Route: GET /download/{orderItem}
 * Signed URL valid for 15 minutes via URL::temporarySignedRoute().
 */
class DownloadController extends Controller
{
    /**
     * Stream a private file to an authenticated, authorised buyer.
     *
     * Guards (checked in order):
     *  1. User is authenticated.
     *  2. The order_item belongs to a PAID order owned by the user.
     *  3. download_count < max_downloads.
     *  4. Signed URL has not expired (Laravel middleware handles this).
     *  5. File exists on the private disk.
     */
    public function download(Request $request, OrderItem $orderItem): StreamedResponse|Response
    {
        // Guard 1 — authenticated
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        // Guard 2 — owns a paid order that contains this item
        $order = $orderItem->order;

        if ($order->buyer_id !== $user->id || ! $order->isPaid()) {
            abort(403, 'You do not have access to this file.');
        }

        // Guard 3 — download limit
        if (! $orderItem->canDownload()) {
            abort(403, 'Download limit reached for this item.');
        }

        // Guard 5 — file exists on the private disk
        $listing = $orderItem->listing;

        if (! $listing->hasFile() || ! Storage::disk('private')->exists($listing->file_path)) {
            abort(404, 'File not found. Please contact support.');
        }

        // Atomically increment download_count inside a transaction
        DB::transaction(function () use ($orderItem, $listing): void {
            // Re-check under lock to prevent race conditions
            $fresh = OrderItem::lockForUpdate()->findOrFail($orderItem->id);

            if (! $fresh->canDownload()) {
                abort(403, 'Download limit reached for this item.');
            }

            $fresh->incrementDownload();
            $listing->increment('downloads_count');
        });

        $fileName = basename($listing->file_path);

        return Storage::disk('private')->download($listing->file_path, $fileName, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Stream a free digital product ZIP via a 15-minute signed URL (works for guests & logged-in users).
     */
    public function downloadFree(OrderItem $orderItem): StreamedResponse|Response
    {
        $order = $orderItem->order;
        $listing = $orderItem->listing;

        if (! $order->isPaid() || $listing->isPaid()) {
            abort(403, 'You do not have access to this file.');
        }

        if (! $orderItem->canDownload()) {
            abort(403, 'Download limit reached for this item.');
        }

        if (! $listing->hasFile() || ! Storage::disk('private')->exists($listing->file_path)) {
            abort(404, 'File not found. Please contact support.');
        }

        DB::transaction(function () use ($orderItem, $listing): void {
            $fresh = OrderItem::lockForUpdate()->findOrFail($orderItem->id);

            if (! $fresh->canDownload()) {
                abort(403, 'Download limit reached for this item.');
            }

            $fresh->incrementDownload();
            $listing->increment('downloads_count');
        });

        $fileName = basename($listing->file_path);

        return Storage::disk('private')->download($listing->file_path, $fileName, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Generate a 15-minute temporary signed download URL.
     * Called by the buyer dashboard to get a fresh link.
     */
    public function generateLink(Request $request, OrderItem $orderItem): JsonResponse
    {
        $user = $request->user();
        $order = $orderItem->order;

        if ($order->buyer_id !== $user->id || ! $order->isPaid()) {
            abort(403, 'Access denied.');
        }

        if (! $orderItem->canDownload()) {
            return response()->json([
                'error' => 'Download limit reached.',
            ], 403);
        }

        $url = URL::temporarySignedRoute(
            'download.file',
            now()->addMinutes(15),
            ['orderItem' => $orderItem->id]
        );

        return response()->json(['url' => $url]);
    }
}
