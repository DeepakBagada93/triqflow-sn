@extends('layouts.app')

@section('title', 'Sell on TriqFlow — Publish production AI packs')
@section('meta_description', 'Publish n8n workflows, MCP servers, and agent packs on TriqFlow. Human-reviewed before listing, with Razorpay INR and Stripe USD payouts.')
@section('canonical', route('pages.sell'))

@section('content')

    <header class="border-b border-rule bg-paper-deep">
        <div class="shell py-12 lg:py-16">
            <p class="kicker text-accent">For builders</p>
            <h1 class="mt-3 max-w-2xl font-display text-4xl leading-[0.95] tracking-[-0.03em] sm:text-5xl lg:text-6xl">
                Publish a listing the desk can stand behind.
            </h1>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-ink-soft">
                TriqFlow is an editorial marketplace for production AI automation. Every workflow, MCP server, and rule pack is read and tested before it goes live.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('submissions.create') }}" class="inline-flex items-center gap-2 bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Submit AI Agent or Workflow <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="{{ route('pages.standards') }}" class="inline-flex items-center gap-2 border border-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:bg-ink hover:text-paper">
                    Read the standard
                </a>
                <a href="{{ url('/admin/login') }}" class="inline-flex items-center gap-2 border border-rule px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-muted transition hover:border-ink hover:text-ink">
                    Admin Desk Login
                </a>
            </div>
        </div>
    </header>

    <section class="shell py-14 lg:py-16">
        <div class="grid gap-8 md:grid-cols-3">
            <div class="border border-rule bg-white p-6">
                <p class="kicker text-accent">01 · What sells</p>
                <h2 class="mt-2 font-display text-2xl leading-tight">Tested workflows &amp; packs</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                    n8n / Make blueprints with real error handling, MCP servers with clean tool schemas, and Claude/Cursor rules with benchmarks.
                </p>
            </div>

            <div class="border border-rule bg-white p-6">
                <p class="kicker text-accent">02 · Review</p>
                <h2 class="mt-2 font-display text-2xl leading-tight">Read before it ships</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                    We inspect your archive, verify environment variables, and publish a clear cost-per-run note so buyers know what they are buying.
                </p>
            </div>

            <div class="border border-rule bg-white p-6">
                <p class="kicker text-accent">03 · Distribution</p>
                <h2 class="mt-2 font-display text-2xl leading-tight">Free &amp; instant delivery</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                    Approved skills, workflows, and agent packs ship free with instant email delivery and signed ZIP downloads.
                </p>
            </div>
        </div>
    </section>

@endsection
