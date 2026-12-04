<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api as RazorpayApi;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Stripe;
use Stripe\Webhook as StripeWebhook;

/**
 * Idempotent payment webhook handlers.
 *
 * Both handlers verify signatures first and then use
 * `gateway_payment_id` as the idempotency key — if that
 * payment ID already exists in `orders`, we return 200
 * immediately without creating a duplicate order.
 */
class WebhookController extends Controller
{
    // ─── Razorpay ─────────────────────────────────────────────────────────────

    /**
     * POST /webhooks/razorpay
     * Verifies HMAC-SHA256 signature using X-Razorpay-Signature header.
     */
    public function razorpay(Request $request): Response
    {
        $webhookBody = $request->getContent();
        $webhookSignature = $request->header('X-Razorpay-Signature', '');
        $webhookSecret = config('services.razorpay.webhook_secret');

        // Signature verification
        try {
            $api = new RazorpayApi(
                config('services.razorpay.key_id'),
                config('services.razorpay.key_secret')
            );
            $api->utility->verifyWebhookSignature($webhookBody, $webhookSignature, $webhookSecret);
        } catch (\Exception $e) {
            Log::warning('Razorpay webhook signature mismatch', ['error' => $e->getMessage()]);
            abort(400, 'Invalid webhook signature.');
        }

        $payload = json_decode($webhookBody, true);
        $event = $payload['event'] ?? '';

        if ($event !== 'payment.captured') {
            return response('Event ignored.', 200);
        }

        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
        $razorpayPaymentId = $paymentEntity['id'] ?? null;
        $razorpayOrderId = $paymentEntity['order_id'] ?? null;

        if (! $razorpayPaymentId || ! $razorpayOrderId) {
            return response('Missing payment data.', 422);
        }

        // Idempotency guard — do NOT create a duplicate
        if (Order::where('gateway_payment_id', $razorpayPaymentId)->exists()) {
            Log::info('Razorpay duplicate webhook ignored.', ['payment_id' => $razorpayPaymentId]);

            return response('Already processed.', 200);
        }

        DB::transaction(function () use ($razorpayOrderId, $razorpayPaymentId): void {
            $order = Order::where('gateway_order_id', $razorpayOrderId)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->firstOrFail();

            $order->markAsPaid($razorpayPaymentId);
        });

        return response('OK', 200);
    }

    // ─── Stripe ───────────────────────────────────────────────────────────────

    /**
     * POST /webhooks/stripe
     * Verifies Stripe-Signature header using the webhook signing secret.
     */
    public function stripe(Request $request): Response
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature', '');

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $event = StripeWebhook::constructEvent(
                $payload,
                $sigHeader,
                config('services.stripe.webhook_secret')
            );
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook signature mismatch', ['error' => $e->getMessage()]);
            abort(400, 'Invalid Stripe signature.');
        }

        if ($event->type !== 'checkout.session.completed') {
            return response('Event ignored.', 200);
        }

        /** @var Session $session */
        $session = $event->data->object;
        $stripePaymentId = $session->payment_intent;
        $buyerId = $session->metadata->buyer_id ?? null;
        $listingId = $session->metadata->listing_id ?? null;

        if (! $stripePaymentId || ! $buyerId || ! $listingId) {
            return response('Missing metadata.', 422);
        }

        // Idempotency guard
        if (Order::where('gateway_payment_id', $stripePaymentId)->exists()) {
            Log::info('Stripe duplicate webhook ignored.', ['payment_intent' => $stripePaymentId]);

            return response('Already processed.', 200);
        }

        DB::transaction(function () use ($buyerId, $listingId, $stripePaymentId, $session): void {
            $amountUsd = bcdiv((string) $session->amount_total, '100', 2);

            $order = Order::create([
                'buyer_id' => $buyerId,
                'subtotal' => $amountUsd,
                'tax_amount' => '0.00',
                'total_amount' => $amountUsd,
                'currency' => 'USD',
                'payment_gateway' => 'stripe',
                'gateway_order_id' => $session->id,
                'gateway_payment_id' => $stripePaymentId,
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $listing = Listing::findOrFail($listingId);

            OrderItem::create([
                'order_id' => $order->id,
                'listing_id' => $listing->id,
                'price_paid' => $amountUsd,
            ]);
        });

        return response('OK', 200);
    }
}
