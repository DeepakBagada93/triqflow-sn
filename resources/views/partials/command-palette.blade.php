{{-- ⌘K palette: server-backed search, keyboard-first --}}
<dialog id="palette" class="m-auto mt-[10vh] w-[min(94vw,44rem)] border border-rule bg-paper p-0 text-ink" aria-labelledby="palette-label">
    <div class="flex items-center gap-3 border-b border-rule px-4 py-3">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" class="shrink-0 text-muted" aria-hidden="true">
            <circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.6"/>
            <path d="m13.5 13.5 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>

        <label id="palette-label" for="palette-input" class="sr-only">Search TriqFlow</label>
        <input
            id="palette-input"
            type="search"
            data-palette-input
            autocomplete="off"
            spellcheck="false"
            placeholder="Search listings, dispatches, categories…"
            class="min-w-0 flex-1 border-0 bg-transparent p-0 text-base text-ink placeholder:text-muted focus:outline-none focus:ring-0"
        >

        <button type="button" data-palette-close class="shrink-0 border border-rule px-2 py-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:border-ink hover:text-ink">
            Esc
        </button>
    </div>

    <div data-palette-results class="max-h-[60vh] overflow-y-auto"></div>

    <div class="flex items-center justify-between gap-4 border-t border-rule bg-paper-deep px-4 py-2 text-[10px] uppercase tracking-[0.14em] text-muted">
        <span class="flex items-center gap-3">
            <span>&uarr;&darr; to move</span>
            <span>&crarr; to open</span>
        </span>
        <a href="{{ route('search.index') }}" class="transition hover:text-ink">Full search &rarr;</a>
    </div>
</dialog>
