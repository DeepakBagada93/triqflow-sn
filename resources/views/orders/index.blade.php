@extends('layouts.app')

@section('title', 'My orders — TriqFlow')
@section('meta_description', 'View your TriqFlow orders and download purchased workflows and packs.')

@section('content')
    <header class="border-b border-rule bg-paper-deep">
        <div class="shell py-10 lg:py-14">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="kicker text-accent">Buyer desk</p>
                    <h1 class="mt-3 font-display text-4xl leading-none tracking-[-0.02em] lg:text-5xl">My orders</h1>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="border border-rule px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-soft transition hover:border-ink hover:text-ink">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <section class="shell py-12 lg:py-16">
        @if ($errors->any())
            <div class="mb-6 border border-accent/40 bg-accent/5 px-4 py-3 text-sm text-accent">
                {{ $errors->first() }}
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="border border-dashed border-rule px-6 py-12 text-center">
                <p class="font-display text-3xl leading-tight">No orders yet.</p>
                <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-ink-soft">
                    Browse the workflow library and submit a purchase request on any listing.
                </p>
                <a href="{{ route('sections.show', 'automation') }}" class="mt-6 inline-block bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Browse workflows
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($orders as $order)
                    <div class="border border-rule bg-white p-6">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-rule pb-4">
                            <div>
                                <p class="kicker text-muted">{{ $order->order_number }} &middot; {{ $order->created_at->format('M j, Y') }}</p>
                                <p class="mt-1 font-display text-2xl">{{ $order->currency }} {{ number_format((float) $order->total_amount, 2) }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span @class([
                                    'px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em]',
                                    'bg-emerald-50 text-emerald-800 border border-emerald-200' => $order->status === 'paid',
                                    'bg-amber-50 text-amber-800 border border-amber-200' => $order->status === 'pending',
                                    'bg-rose-50 text-rose-800 border border-rose-200' => in_array($order->status, ['failed', 'refunded'], true),
                                ])>
                                    {{ ucfirst($order->status) }}
                                </span>
                                <a href="{{ route('orders.confirmation', $order) }}" class="text-[10px] font-semibold uppercase tracking-[0.16em] text-ink underline underline-offset-4 hover:text-accent">
                                    Details
                                </a>
                            </div>
                        </div>

                        <ul class="mt-4 divide-y divide-rule">
                            @foreach ($order->items as $item)
                                <li class="flex flex-wrap items-center justify-between gap-4 py-3">
                                    <div>
                                        <a href="{{ route('listings.show', $item->listing) }}" class="font-medium text-ink hover:text-accent">
                                            {{ $item->listing->title }}
                                        </a>
                                        <p class="text-xs text-muted">
                                            Downloads used: {{ $item->download_count }} / {{ $item->max_downloads }}
                                        </p>
                                    </div>

                                    @if ($order->isPaid() && $item->listing->hasFile() && $item->canDownload())
                                        <a href="{{ route('orders.download', $item) }}" class="bg-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                                            Download ZIP &darr;
                                        </a>
                                    @elseif ($order->isPaid() && $item->listing->external_url)
                                        <a href="{{ $item->listing->external_url }}" target="_blank" rel="noopener noreferrer" class="border border-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:bg-ink hover:text-paper">
                                            Open resource &nearr;
                                        </a>
                                    @else
                                        <span class="text-xs text-muted">
                                            {{ $order->isPaid() ? 'No file attached' : 'Awaiting payment verification' }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </section>
@endsection
