@extends('layouts.app')

@section('title', $heading.' — TriqFlow')

@section('content')
    <section class="shell py-16 lg:py-24">
        <div class="mx-auto max-w-lg border border-rule bg-white p-8">
            <p class="kicker text-accent">The Tuesday briefing</p>
            <h1 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em]">{{ $heading }}</h1>
            <p class="mt-4 text-sm leading-relaxed text-ink-soft">{{ $message }}</p>

            <a href="{{ route('home') }}" class="mt-6 inline-flex items-center gap-2 bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                Back to TriqFlow <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>
@endsection
