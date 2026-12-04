<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Mail\OrderSubmittedMail;
use App\Models\Listing;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['items.listing'])
            ->latest()
            ->paginate(12);

        return view('orders.index', ['orders' => $orders]);
    }

    /**
     * Form-filled purchase request for a listing.
     * Creates a pending Order + OrderItem for either an authenticated buyer or a guest.
     */
    public function store(Request $request, Listing $listing): RedirectResponse
    {
        if ($listing->status !== 'published') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'payment_method' => ['required', 'in:manual_upi,razorpay_link,stripe_invoice,free_request'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'subscribe_newsletter' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        if (! $user) {
            $user = User::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'buyer',
                ]
            );
        }

        $isFree = ! $listing->isPaid();
        $gateway = $validated['payment_method'] === 'stripe_invoice' ? 'stripe' : 'razorpay';
        $currency = $validated['payment_method'] === 'stripe_invoice' ? 'USD' : 'INR';
        $amount = $isFree ? '0.00' : (string) $listing->price;

        $order = DB::transaction(function () use ($user, $validated, $listing, $gateway, $currency, $amount, $isFree): Order {
            $order = Order::create([
                'buyer_id' => $user->id,
                'buyer_name' => $validated['name'],
                'buyer_email' => $validated['email'],
                'subtotal' => $amount,
                'tax_amount' => '0.00',
                'total_amount' => $amount,
                'currency' => $currency,
                'payment_gateway' => $gateway,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'status' => $isFree ? 'paid' : 'pending',
                'paid_at' => $isFree ? now() : null,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'listing_id' => $listing->id,
                'price_paid' => $amount,
            ]);

            return $order;
        });

        if ($isFree || $request->boolean('subscribe_newsletter')) {
            $subscriber = NewsletterSubscriber::firstOrNew(['email' => $validated['email']]);
            if ($subscriber->status !== 'confirmed') {
                $subscriber->fill([
                    'status' => 'confirmed',
                    'source' => $isFree ? 'free_skill' : 'checkout',
                    'confirm_token' => null,
                    'unsubscribe_token' => $subscriber->unsubscribe_token ?: Str::random(40),
                    'subscribed_at' => now(),
                ])->save();
            }
        }

        if (! $request->user() && $user->wasRecentlyCreated) {
            Auth::login($user);
        }

        $signedUrl = URL::temporarySignedRoute(
            'orders.confirmation',
            now()->addDays(7),
            ['order' => $order->order_number]
        );

        Mail::to($validated['email'])->send(new OrderSubmittedMail($order->load('items.listing'), $signedUrl));

        $flash = $isFree
            ? 'Access unlocked & subscribed. Your free skill/ZIP has been sent to your email and is ready to download below.'
            : 'Order submitted. Check your inbox for payment and delivery details.';

        return redirect($signedUrl)->with('order_status', $flash);
    }

    public function confirmation(Request $request, Order $order): View
    {
        $isOwner = $request->user() && $request->user()->id === $order->buyer_id;

        if (! $isOwner && ! $request->hasValidSignature()) {
            abort(403, 'Invalid or expired order confirmation link.');
        }

        $order->load('items.listing');

        return view('orders.confirmation', ['order' => $order]);
    }

    public function downloadLink(Request $request, OrderItem $orderItem): RedirectResponse
    {
        $user = $request->user();
        $order = $orderItem->order;

        if (! $user || $order->buyer_id !== $user->id || ! $order->isPaid()) {
            abort(403, 'Access denied.');
        }

        if (! $orderItem->canDownload()) {
            return back()->withErrors(['download' => 'Download limit reached for this item.']);
        }

        $signedDownload = URL::temporarySignedRoute(
            'download.file',
            now()->addMinutes(15),
            ['orderItem' => $orderItem->id]
        );

        return redirect($signedDownload);
    }
}
