@extends('layouts.app')

@section('title', 'Authors & Editorial Desk — TriqFlow')
@section('meta_description', 'Meet the engineers, researchers, and editors behind TriqFlow. Every guide and benchmark is authored and verified by practitioners.')
@section('canonical', route('authors.index'))

@section('content')
    <section class="shell py-12 lg:py-16">
        <div class="max-w-3xl border-b border-rule pb-8">
            <p class="kicker text-accent">Editorial &amp; Engineering Desk</p>
            <h1 class="mt-3 font-display text-4xl leading-[0.96] tracking-[-0.02em] sm:text-5xl">
                Authors &amp; Contributors
            </h1>
            <p class="mt-4 text-lg leading-relaxed text-ink-soft">
                TriqFlow articles, teardowns, and benchmarks are written by engineers and operators who build and test AI systems in production.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($authors as $author)
                <a href="{{ route('authors.show', $author) }}" class="group flex flex-col justify-between border border-rule bg-white p-6 transition hover:border-ink">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="grid size-11 shrink-0 place-items-center rounded-full bg-ink font-display text-lg text-paper">
                                {{ \Illuminate\Support\Str::of($author->name)->substr(0, 1) }}
                            </span>
                            <div>
                                <h2 class="font-display text-2xl leading-tight group-hover:text-accent">{{ $author->name }}</h2>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">
                                    {{ $author->editorial_role ?: ucfirst($author->role) }}
                                </p>
                            </div>
                        </div>

                        @if ($author->bio)
                            <p class="mt-4 text-sm leading-relaxed text-ink-soft">{{ \Illuminate\Support\Str::limit($author->bio, 150) }}</p>
                        @endif
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-rule pt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">
                        <span>{{ $author->posts_count }} published {{ \Illuminate\Support\Str::plural('article', $author->posts_count) }}</span>
                        <span class="text-ink group-hover:text-accent">Profile &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
