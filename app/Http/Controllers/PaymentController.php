<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Payment\CreateRazorpayOrderRequest;
use App\Http\Requests\Payment\CreateStripeSessionRequest;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api as RazorpayApi;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;

/**
 * Handles checkout session creation for Razorpay (INR) and Stripe (USD).
 */
class PaymentController extends Controller
{
    // ─── Razorpay ─────────────────────────────────────────────────────────────

    /**
     * Create a Razorpay order and return the order ID + key to the frontend.
     */
    public function createRazorpayOrder(CreateRazorpayOrderRequest $request): JsonResponse
    {
        $listing = Listing::published()->findOrFail($request->listing_id);

        $amountPaisa = (int) bcmul((string) $listing->price, '100'); // Convert INR → paise

        $razorpay = new RazorpayApi(
            config('services.razorpay.key_id'),
            config('services.razorpay.key_secret')
        );

        $razorpayOrder = $razorpay->order->create([
            'amount' => $amountPaisa,
            'currency' => 'INR',
            'receipt' => 'triqflow_'.$request->user()->id.'_'.$listing->id,
        ]);

        // Create a pending order in our DB
        $order = DB::transaction(function () use ($request, $listing, $razorpayOrder): Order {
            $order = Order::create([
                'buyer_id' => $request->user()->id,
                'subtotal' => $listing->price,
                'tax_amount' => '0.00',
                'total_amount' => $listing->price,
                'currency' => 'INR',
                'payment_gateway' => 'razorpay',
                'gateway_order_id' => $razorpayOrder->id,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'listing_id' => $listing->id,
                'price_paid' => $listing->price,
            ]);

            return $order;
        });

        return response()->json([
            'razorpay_order_id' => $razorpayOrder->id,
            'amount' => $amountPaisa,
            'currency' => 'INR',
            'key_id' => config('services.razorpay.key_id'),
            'order_number' => $order->order_number,
            'listing_title' => $listing->title,
        ]);
    }

    // ─── Stripe ───────────────────────────────────────────────────────────────

    /**
     * Create a Stripe Checkout session and return the session URL.
     */
    public function createStripeSession(CreateStripeSessionRequest $request): JsonResponse
    {
        $listing = Listing::published()->findOrFail($request->listing_id);

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) bcmul((string) $listing->price, '100'),
                    'product_data' => [
                        'name' => $listing->title,
                        'description' => $listing->tagline ?? '',
                    ],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => config('app.url').'/checkout/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => config('app.url').'/checkout/cancel',
            'metadata' => [
                'buyer_id' => $request->user()->id,
                'listing_id' => $listing->id,
            ],
        ]);

        return response()->json([
            'checkout_url' => $session->url,
            'session_id' => $session->id,
        ]);
    }
}
