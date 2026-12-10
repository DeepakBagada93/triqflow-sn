@extends('layouts.app')

@section('title', 'Order '.$order->order_number.' — TriqFlow')
@section('meta_description', 'Order confirmation and payment instructions for TriqFlow order '.$order->order_number)

@section('content')
    <section class="shell py-12 lg:py-16">
        <div class="mx-auto max-w-2xl border border-rule bg-white p-5 sm:p-8">
            @if (session('order_status'))
                <div class="mb-6 border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    {{ session('order_status') }}
                </div>
            @endif

            <p class="kicker text-accent">Order {{ $order->order_number }}</p>
            <h1 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em]">
                {{ $order->isPaid() ? 'Payment confirmed' : 'Purchase request received' }}
            </h1>

            <p class="mt-4 text-sm leading-relaxed text-ink-soft">
                @if ($order->isPaid())
                    Your order is verified. You can download your files below (signed links expire after 15 minutes).
                @else
                    We recorded your purchase request for <strong>{{ $order->buyer_email ?? $order->buyer?->email }}</strong>. Our desk will send your payment link / UPI instructions and unlock your download as soon as payment clears.
                @endif
            </p>

            <dl class="mt-6 space-y-3 border-y border-rule py-5 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="shrink-0 text-muted">Order number</dt>
                    <dd class="min-w-0 text-right font-medium break-all">{{ $order->order_number }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="shrink-0 text-muted">Status</dt>
                    <dd class="text-right font-medium uppercase tracking-[0.12em]">{{ $order->status }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="shrink-0 text-muted">Payment preference</dt>
                    <dd class="min-w-0 text-right font-medium">{{ str_replace('_', ' ', ucfirst($order->payment_method ?? $order->payment_gateway)) }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="shrink-0 text-muted">Total</dt>
                    <dd class="text-right font-medium">{{ $order->currency }} {{ number_format((float) $order->total_amount, 2) }}</dd>
                </div>
            </dl>

            <div class="mt-6 space-y-3">
                @foreach ($order->items as $item)
                    <div class="flex flex-wrap items-center justify-between gap-4 border border-rule bg-paper px-4 py-3">
                        <div>
                            <p class="font-medium">{{ $item->listing->title }}</p>
                            <p class="text-xs text-muted">{{ $order->currency }} {{ number_format((float) $item->price_paid, 2) }}</p>
                        </div>

                        @if ($order->isPaid())
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($item->listing->hasFile() && ! $item->listing->isPaid())
                                    <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('download.free', now()->addMinutes(15), ['orderItem' => $item->id]) }}" class="bg-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                                        Download ZIP &darr;
                                    </a>
                                @elseif ($item->listing->hasFile() && auth()->check() && auth()->id() === $order->buyer_id)
                                    <a href="{{ route('orders.download', $item) }}" class="bg-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                                        Download ZIP &darr;
                                    </a>
                                @endif

                                @if ($item->listing->external_url)
                                    <a href="{{ $item->listing->external_url }}" target="_blank" rel="noopener noreferrer" class="border border-ink px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink transition hover:bg-ink hover:text-paper">
                                        Open resource &rarr;
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                @auth
                    <a href="{{ route('orders.index') }}" class="bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Go to my orders &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-ink px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                        Sign in to manage orders &rarr;
                    </a>
                @endauth

                <a href="{{ route('sections.show', 'automation') }}" class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-soft hover:text-accent">
                    Back to library
                </a>
            </div>
        </div>
    </section>
@endsection
