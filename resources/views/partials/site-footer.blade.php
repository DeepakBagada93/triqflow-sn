@php
    $footerColumns = [
        'Pillars' => [
            ['label' => 'AI News', 'href' => route('sections.show', 'ai-news')],
            ['label' => 'AI Agents', 'href' => route('sections.show', 'ai-agents')],
            ['label' => 'Automation', 'href' => route('sections.show', 'automation')],
            ['label' => 'Developer Tools', 'href' => route('sections.show', 'developer-tools')],
            ['label' => 'Tutorials', 'href' => route('sections.show', 'tutorials')],
            ['label' => 'Research', 'href' => route('sections.show', 'research')],
        ],
        'Platform' => [
            ['label' => 'Resources & Templates', 'href' => route('pages.resources')],
            ['label' => 'Skills & Rules', 'href' => route('market.skills')],
            ['label' => 'Free Directory', 'href' => route('market.directory')],
            ['label' => 'Authors', 'href' => route('authors.index')],
            ['label' => 'Newsletter', 'href' => route('pages.newsletter')],
        ],
        'Company' => [
            ['label' => 'About & Standards', 'href' => route('pages.about')],
            ['label' => 'Contact & Partnerships', 'href' => route('pages.contact')],
            ['label' => 'Sponsor the desk', 'href' => route('pages.sponsor')],
            ['label' => 'Publish a listing', 'href' => route('pages.sell')],
        ],
    ];
@endphp

<footer class="bg-ink text-paper">
    <div class="shell py-14 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="font-display text-4xl leading-none tracking-[-0.03em]" aria-label="TriqFlow home">
                    TriqFlow<span class="text-accent-soft">.</span>
                </a>
                <p class="mt-2 text-xs font-semibold uppercase tracking-[0.18em] text-accent-soft">
                    Discover. Build. Automate.
                </p>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-paper/60">
                    Global AI intelligence and automation engineering platform connecting AI knowledge with practical implementation.
                </p>
                <a href="{{ route('pages.contact') }}" class="mt-6 inline-flex items-center gap-2 border border-paper/30 px-4 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] transition hover:border-paper hover:bg-paper hover:text-ink">
                    Partner with us
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @foreach ($footerColumns as $heading => $links)
                <div>
                    <h2 class="kicker text-paper/45">{{ $heading }}</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($links as $link)
                            <li>
                                <a href="{{ $link['href'] }}" class="text-sm text-paper/75 transition hover:text-white">
                                    {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-paper/15 pt-6 text-[11px] text-paper/45 sm:flex-row sm:items-center sm:justify-between">
            <p>
                &copy; {{ date('Y') }} TriqFlow &mdash; Discover. Build. Automate.
                Built with
                <a href="https://saasnext.in/" target="_blank" rel="noopener noreferrer" class="text-paper/75 underline decoration-paper/30 underline-offset-4 transition hover:text-white">Topclues Solutions</a>
                &amp;
                <a href="https://deepakbagada.in/" target="_blank" rel="noopener noreferrer" class="text-paper/75 underline decoration-paper/30 underline-offset-4 transition hover:text-white">Deepak Bagada</a>.
            </p>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 uppercase tracking-[0.16em]">
                <span>Razorpay &middot; UPI &middot; Stripe</span>
                <a href="{{ route('feed') }}" class="transition hover:text-white">RSS</a>
                <a href="{{ route('sitemap') }}" class="transition hover:text-white">Sitemap</a>
                <a href="{{ route('llms') }}" class="transition hover:text-white">llms.txt</a>
            </div>
        </div>
    </div>
</footer>
