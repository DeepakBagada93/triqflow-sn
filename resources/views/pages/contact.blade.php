@extends('layouts.app')

@section('title', 'Contact & Partnerships — TriqFlow')
@section('meta_description', 'Contact the TriqFlow editorial desk for partnerships, sponsorships, research collaborations, or technical corrections.')
@section('canonical', route('pages.contact'))

@section('content')
    <section class="shell py-12 lg:py-16">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="min-w-0 lg:col-span-6">
                <p class="kicker text-accent">Contact &amp; Partnerships</p>
                <h1 class="mt-3 font-display text-4xl leading-[0.96] tracking-[-0.02em] sm:text-5xl">
                    Talk to the TriqFlow desk.
                </h1>
                <p class="mt-4 text-lg leading-relaxed text-ink-soft">
                    Reach out for sponsorship inquiries, technical partnerships, open-source tool submissions, or editorial corrections.
                </p>

                <div class="mt-8 space-y-4 border-t border-rule pt-6 text-sm text-ink-soft">
                    <p><strong class="text-ink">Editorial &amp; Corrections:</strong> <a href="mailto:hello@triqflow.com" class="underline hover:text-accent">hello@triqflow.com</a></p>
                    <p><strong class="text-ink">Sponsorships &amp; Partnerships:</strong> <a href="{{ route('pages.sponsor') }}" class="underline hover:text-accent">View sponsorship tiers &rarr;</a></p>
                    <p><strong class="text-ink">Submit a Tool or Workflow:</strong> <a href="{{ route('pages.sell') }}" class="underline hover:text-accent">Creator onboarding &rarr;</a></p>
                </div>
            </div>

            <div class="min-w-0 border border-rule bg-white p-6 sm:p-8 lg:col-span-6">
                <h2 class="font-display text-2xl">Send a partnership or inquiry</h2>
                <p class="mt-2 text-sm text-ink-soft">We respond to every legitimate engineering and partnership note within 2 business days.</p>

                @if (session('sponsor_submitted'))
                    <div class="mt-6 border border-ink bg-paper-deep p-4 text-sm text-ink">
                        Thank you — your note has been logged for the TriqFlow desk.
                    </div>
                @endif

                <form method="POST" action="{{ route('sponsor.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="company_name" class="kicker text-muted">Company or Name</label>
                        <input id="company_name" type="text" name="company_name" required class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                    </div>
                    <div>
                        <label for="contact_email" class="kicker text-muted">Email</label>
                        <input id="contact_email" type="email" name="contact_email" required class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                    </div>
                    <div>
                        <label for="website_url" class="kicker text-muted">Website URL</label>
                        <input id="website_url" type="url" name="website_url" required placeholder="https://" class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                    </div>
                    <input type="hidden" name="tier" value="desk">
                    <div>
                        <label for="notes" class="kicker text-muted">Message</label>
                        <textarea id="notes" name="notes" rows="4" class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none"></textarea>
                    </div>
                    <button type="submit" class="bg-ink px-6 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Send inquiry &rarr;
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
