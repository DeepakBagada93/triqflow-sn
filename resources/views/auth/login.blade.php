@extends('layouts.app')

@section('title', 'Sign in — TriqFlow')
@section('meta_description', 'Sign in to your TriqFlow buyer account to view orders and download purchased packs.')

@section('content')
    <section class="shell py-14 lg:py-20">
        <div class="mx-auto max-w-md border border-rule bg-white p-6 sm:p-8">
            <p class="kicker text-accent">Buyer desk</p>
            <h1 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em]">Sign in</h1>
            <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                Access your orders and 15-minute signed download links.
            </p>

            @if ($errors->any())
                <div class="mt-5 border border-accent/40 bg-accent/5 px-4 py-3 text-sm text-accent">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="kicker text-muted">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1.5 w-full border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <div>
                    <label for="password" class="kicker text-muted">Password</label>
                    <input id="password" name="password" type="password" required class="mt-1.5 w-full border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <label class="flex items-center gap-2 text-xs text-ink-soft">
                    <input type="checkbox" name="remember" class="border-rule">
                    Keep me signed in on this device
                </label>

                <button type="submit" class="flex w-full items-center justify-center gap-2 bg-ink px-5 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Sign in <span aria-hidden="true">&rarr;</span>
                </button>
            </form>

            <p class="mt-6 border-t border-rule pt-5 text-sm text-ink-soft">
                New here? <a href="{{ route('register') }}" class="font-medium text-ink underline underline-offset-4 hover:text-accent">Create a buyer account</a>.
            </p>
        </div>
    </section>
@endsection
