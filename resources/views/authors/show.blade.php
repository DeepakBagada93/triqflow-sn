@extends('layouts.app')

@section('title', $author->name.' — TriqFlow Author')
@section('meta_description', $author->bio ?? 'Articles and engineering teardowns by '.$author->name.' on TriqFlow.')
@section('canonical', route('authors.show', $author))

@section('schema')
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $author->name,
            'description' => $author->bio,
            'jobTitle' => $author->editorial_role,
            'url' => route('authors.show', $author),
            'sameAs' => array_values(array_filter([$author->website_url, $author->github_url, $author->x_url])),
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')
    <section class="border-b border-rule py-12 lg:py-16">
        <div class="shell">
            <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">
                <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('authors.index') }}" class="hover:text-ink">Authors</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink">{{ $author->name }}</span>
            </nav>

            <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                <div class="max-w-2xl">
                    <p class="kicker text-accent">{{ $author->editorial_role ?: 'TriqFlow Contributor' }}</p>
                    <h1 class="mt-2 font-display text-4xl leading-none tracking-[-0.02em] sm:text-5xl">
                        {{ $author->name }}
                    </h1>
                    @if ($author->bio)
                        <p class="mt-4 text-lg leading-relaxed text-ink-soft">{{ $author->bio }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap gap-2">
                    @if ($author->website_url)
                        <a href="{{ $author->website_url }}" target="_blank" rel="noopener noreferrer" class="border border-rule px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink hover:border-ink">Website</a>
                    @endif
                    @if ($author->github_url)
                        <a href="{{ $author->github_url }}" target="_blank" rel="noopener noreferrer" class="border border-rule px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink hover:border-ink">GitHub</a>
                    @endif
                    @if ($author->x_url)
                        <a href="{{ $author->x_url }}" target="_blank" rel="noopener noreferrer" class="border border-rule px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-ink hover:border-ink">X / Twitter</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="shell py-12 lg:py-16">
        <h2 class="kicker text-muted">Published Articles ({{ $posts->total() }})</h2>

        @if ($posts->isEmpty())
            <p class="mt-6 text-sm text-ink-soft">No published articles yet.</p>
        @else
            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="flex flex-col justify-between border border-rule bg-white p-6 transition hover:border-ink">
                        <div>
                            <div class="flex items-center justify-between gap-2 kicker text-muted">
                                <span class="text-accent">{{ $post->sectionLabel() }}</span>
                                <span>{{ $post->read_minutes }} min</span>
                            </div>
                            <h3 class="mt-3 font-display text-2xl leading-tight">
                                <a href="{{ $post->url() }}" class="hover:text-accent">{{ $post->title }}</a>
                            </h3>
                            @if ($post->deck)
                                <p class="mt-2 text-sm text-ink-soft">{{ $post->deck }}</p>
                            @endif
                        </div>
                        <time datetime="{{ $post->published_at?->toDateString() }}" class="mt-5 block border-t border-rule pt-3 text-[11px] text-muted">
                            {{ $post->published_at?->format('F j, Y') }}
                        </time>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
@endsection
