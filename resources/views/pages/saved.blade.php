@extends('layouts.app')

@section('title', 'Saved items — TriqFlow')
@section('meta_description', 'Your saved listings and dispatches. Stored on this device only.')
@section('canonical', route('pages.saved'))

@section('content')

    <header class="border-b border-rule bg-paper-deep">
        <div class="shell py-10 lg:py-14">
            <p class="kicker text-accent">Your desk</p>
            <h1 class="mt-3 font-display text-4xl leading-none tracking-[-0.02em] lg:text-5xl">
                Saved for later
            </h1>
            <p class="mt-4 max-w-lg text-sm leading-relaxed text-ink-soft">
                Kept on this device in your browser &mdash; no account, no tracking. Clear the browser and the list clears with it.
            </p>
        </div>
    </header>

    <section class="shell py-12 lg:py-16">
        <div class="grid gap-12 lg:grid-cols-[1.4fr_1fr] lg:gap-0">
            <div class="min-w-0 lg:pr-12">
                <div class="flex flex-wrap items-baseline justify-between gap-2 border-b-2 border-ink pb-3">
                    <h2 class="kicker">Saved listings</h2>
                    <div class="flex items-center gap-4">
                        <button type="button" data-saved-export="md" class="text-[10px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:text-ink">
                            Export MD
                        </button>
                        <button type="button" data-saved-export="csv" class="text-[10px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:text-ink">
                            Export CSV
                        </button>
                        <button type="button" data-saved-clear class="text-[10px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:text-accent">
                            Clear all
                        </button>
                    </div>
                </div>

                <ul data-saved-list class="mt-2"></ul>

                <div data-saved-empty class="mt-8 border border-dashed border-rule px-6 py-12 text-center">
                    <p class="font-display text-3xl leading-tight">Nothing saved yet.</p>
                    <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-ink-soft">
                        Use the bookmark on any listing to keep it here. A saved shortlist is the fastest way to compare before you buy.
                    </p>
                    <a href="{{ route('sections.show', 'automation') }}" class="mt-6 inline-block bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Browse the library
                    </a>
                </div>
            </div>

            <aside class="min-w-0 lg:border-l lg:border-rule lg:pl-12">
                <div class="flex items-baseline justify-between border-b-2 border-ink pb-3">
                    <h2 class="kicker">Recently viewed</h2>
                    <span class="kicker text-muted">This device</span>
                </div>

                <ul data-history-list class="mt-2 divide-y divide-rule text-sm"></ul>

                <p data-history-empty class="mt-6 text-sm leading-relaxed text-muted">
                    Pages you open will appear here, so you can pick up where you stopped.
                </p>

                <div class="mt-8 border border-rule bg-paper-deep p-5">
                    <p class="kicker text-accent">Compare</p>
                    <p class="mt-2 font-display text-2xl leading-tight">
                        Shortlist up to three and read them side by side.
                    </p>
                    <button type="button" data-compare-open class="mt-4 inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:text-accent">
                        Open comparison <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </aside>
        </div>
    </section>

@endsection
