@extends('layouts.app')

@section('title', 'Create account — TriqFlow')
@section('meta_description', 'Create a TriqFlow buyer account to manage orders and download production AI packs.')

@section('content')
    <section class="shell py-14 lg:py-20">
        <div class="mx-auto max-w-md border border-rule bg-white p-6 sm:p-8">
            <p class="kicker text-accent">Buyer desk</p>
            <h1 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em]">Create account</h1>
            <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                Keep your orders, invoices, and signed download links in one place.
            </p>

            @if ($errors->any())
                <div class="mt-5 border border-accent/40 bg-accent/5 px-4 py-3 text-sm text-accent">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="kicker text-muted">Full name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="mt-1.5 w-full border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <div>
                    <label for="email" class="kicker text-muted">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1.5 w-full border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <div>
                    <label for="password" class="kicker text-muted">Password (min. 8 characters)</label>
                    <input id="password" name="password" type="password" required class="mt-1.5 w-full border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="kicker text-muted">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1.5 w-full border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                </div>

                <button type="submit" class="flex w-full items-center justify-center gap-2 bg-ink px-5 py-3.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                    Create account <span aria-hidden="true">&rarr;</span>
                </button>
            </form>

            <p class="mt-6 border-t border-rule pt-5 text-sm text-ink-soft">
                Already have an account? <a href="{{ route('login') }}" class="font-medium text-ink underline underline-offset-4 hover:text-accent">Sign in</a>.
            </p>
        </div>
    </section>
@endsection
