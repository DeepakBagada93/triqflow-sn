@extends('layouts.app')

@section('title', 'Submit AI Agent, Workflow or Tool — TriqFlow')
@section('meta_description', 'Submit your AI agent, n8n workflow, MCP server, or skill pack to TriqFlow. Every submission is reviewed by our editorial desk before publishing.')
@section('canonical', route('submissions.create'))

@section('content')
    <section class="border-b border-rule bg-paper-deep py-12 lg:py-16">
        <div class="shell max-w-4xl">
            <p class="kicker text-accent">Community &amp; Creator Submissions</p>
            <h1 class="mt-3 font-display text-4xl leading-[0.96] tracking-[-0.02em] sm:text-5xl">
                Submit an AI Agent, Workflow, or MCP Server
            </h1>
            <p class="mt-4 text-lg leading-relaxed text-ink-soft">
                Anyone can submit a production AI agent, n8n/Make workflow, MCP server, or rule pack. Every entry enters our editorial review queue before going live to protect quality and search integrity.
            </p>
        </div>
    </section>

    <section class="shell py-12 lg:py-16">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="min-w-0 lg:col-span-8">
                @if (session('submission_status'))
                    <div class="mb-8 border border-ink bg-paper-deep p-5 text-sm text-ink">
                        {{ session('submission_status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-8 border border-accent bg-white p-5 text-sm text-accent">
                        <p class="font-semibold">Please fix the following before submitting:</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('submissions.store') }}" class="space-y-6 border border-rule bg-white p-6 sm:p-8">
                    @csrf

                    @guest
                        <div class="grid gap-4 border-b border-rule pb-6 sm:grid-cols-2">
                            <div>
                                <label for="submitter_name" class="kicker text-muted">Your Name *</label>
                                <input id="submitter_name" type="text" name="submitter_name" value="{{ old('submitter_name') }}" required
                                    class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                            </div>
                            <div>
                                <label for="submitter_email" class="kicker text-muted">Your Email *</label>
                                <input id="submitter_email" type="email" name="submitter_email" value="{{ old('submitter_email') }}" required
                                    class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                            </div>
                        </div>
                    @endguest

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="title" class="kicker text-muted">Title *</label>
                            <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Autonomous Lead Qualifier Agent"
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                        </div>

                        <div>
                            <label for="category_id" class="kicker text-muted">Category *</label>
                            <select id="category_id" name="category_id" required
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id') === $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="tagline" class="kicker text-muted">One-line Outcome (Tagline) *</label>
                        <input id="tagline" type="text" name="tagline" value="{{ old('tagline') }}" required placeholder="What it automates + core stack (10–200 chars)"
                            class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="listing_type" class="kicker text-muted">Listing Type *</label>
                            <select id="listing_type" name="listing_type" required
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                                <option value="free_directory" @selected(old('listing_type') === 'free_directory')>Free Directory / Open Source</option>
                                <option value="freemium" @selected(old('listing_type') === 'freemium')>Freemium</option>
                                <option value="paid_product" @selected(old('listing_type') === 'paid_product')>Paid Pack</option>
                            </select>
                        </div>

                        <div>
                            <label for="currency" class="kicker text-muted">Currency *</label>
                            <select id="currency" name="currency" required
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                                <option value="INR" @selected(old('currency') === 'INR')>INR</option>
                                <option value="USD" @selected(old('currency') === 'USD')>USD</option>
                            </select>
                        </div>

                        <div>
                            <label for="price" class="kicker text-muted">Price (if paid)</label>
                            <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', 0) }}"
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="description" class="kicker text-muted">Architecture &amp; Capabilities *</label>
                        <textarea id="description" name="description" rows="5" required placeholder="Explain the architecture, inputs/outputs, error handling, and real-world use case..."
                            class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="setup_guide" class="kicker text-muted">Setup &amp; Verification Steps *</label>
                        <textarea id="setup_guide" name="setup_guide" rows="4" required placeholder="Required environment variables, installation commands, and smoke-test steps..."
                            class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">{{ old('setup_guide') }}</textarea>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="tech_stack" class="kicker text-muted">Tech Stack (comma-separated)</label>
                            <input id="tech_stack" type="text" name="tech_stack" value="{{ old('tech_stack') }}" placeholder="n8n, LangGraph, Groq"
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                        </div>

                        <div>
                            <label for="compatibility_version" class="kicker text-muted">Compatibility</label>
                            <input id="compatibility_version" type="text" name="compatibility_version" value="{{ old('compatibility_version') }}" placeholder="n8n 1.60+ / MCP 1.0"
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                        </div>

                        <div>
                            <label for="cost_per_run" class="kicker text-muted">Est. Cost Per Run</label>
                            <input id="cost_per_run" type="text" name="cost_per_run" value="{{ old('cost_per_run') }}" placeholder="$0.004 / run"
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="external_url" class="kicker text-muted">GitHub / Repository / Landing URL</label>
                            <input id="external_url" type="url" name="external_url" value="{{ old('external_url') }}" placeholder="https://github.com/..."
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                        </div>

                        <div>
                            <label for="demo_video_url" class="kicker text-muted">Demo Video URL</label>
                            <input id="demo_video_url" type="url" name="demo_video_url" value="{{ old('demo_video_url') }}" placeholder="https://..."
                                class="mt-1.5 w-full border border-rule bg-paper px-3 py-2.5 text-sm focus:border-ink focus:outline-none">
                        </div>
                    </div>

                    <button type="submit" class="bg-ink px-6 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Submit for Editorial Review &rarr;
                    </button>
                </form>
            </div>

            <aside class="min-w-0 space-y-6 lg:col-span-4">
                <div class="border border-rule bg-paper-deep p-6">
                    <p class="kicker text-accent">Review Policy</p>
                    <h2 class="mt-2 font-display text-2xl">How submissions go live</h2>
                    <ul class="mt-4 space-y-2.5 text-sm text-ink-soft">
                        <li>1. Every submission enters <code class="text-ink">pending_review</code>.</li>
                        <li>2. Our editorial desk verifies setup steps, schemas, and unit economics.</li>
                        <li>3. Approved listings publish to the relevant pillar and directory.</li>
                    </ul>
                </div>

                @if ($mySubmissions->isNotEmpty())
                    <div class="border border-rule bg-white p-6">
                        <p class="kicker text-muted">Your Recent Submissions</p>
                        <ul class="mt-4 space-y-3 text-sm">
                            @foreach ($mySubmissions as $item)
                                <li class="flex items-center justify-between gap-2 border-b border-rule pb-2 last:border-b-0 last:pb-0">
                                    <span class="font-medium">{{ $item->title }}</span>
                                    <span class="kicker text-[9px] text-accent">{{ str_replace('_', ' ', $item->status) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
