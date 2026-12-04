<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Mail\NewsletterConfirmMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'source' => ['nullable', 'string', 'max:64'],
        ]);

        $subscriber = NewsletterSubscriber::where('email', $validated['email'])->first();

        if ($subscriber && $subscriber->status === 'confirmed') {
            return back()->with('newsletter_status', 'You are already confirmed for the Tuesday briefing.');
        }

        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => $validated['email']],
            [
                'source' => $validated['source'] ?? 'homepage',
                'status' => 'pending',
                'confirm_token' => Str::random(48),
                'unsubscribe_token' => $subscriber?->unsubscribe_token ?? Str::random(48),
                'unsubscribed_at' => null,
            ]
        );

        Mail::to($subscriber->email)->send(new NewsletterConfirmMail($subscriber));

        return back()->with('newsletter_status', 'Check your inbox to confirm your Tuesday briefing subscription.');
    }

    public function confirm(string $token): View
    {
        $subscriber = NewsletterSubscriber::where('confirm_token', $token)->firstOrFail();

        $subscriber->update([
            'status' => 'confirmed',
            'confirm_token' => null,
            'confirmed_at' => now(),
        ]);

        return view('pages.newsletter-status', [
            'heading' => 'Subscription confirmed.',
            'message' => 'You are on the list for the Tuesday briefing. Every issue includes a one-click unsubscribe link.',
        ]);
    }

    public function unsubscribe(string $token): View
    {
        $subscriber = NewsletterSubscriber::where('unsubscribe_token', $token)->firstOrFail();

        $subscriber->update([
            'status' => 'unsubscribed',
            'unsubscribed_at' => now(),
        ]);

        return view('pages.newsletter-status', [
            'heading' => 'Unsubscribed.',
            'message' => 'You have been removed from the TriqFlow Tuesday briefing.',
        ]);
    }
}
