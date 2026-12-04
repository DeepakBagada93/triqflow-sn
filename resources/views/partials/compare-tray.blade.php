{{-- Compare tray + dialog. Rendered hidden; JS fills it from localStorage. --}}
<div data-compare-tray hidden class="fixed bottom-3 right-3 z-50 w-[min(20rem,calc(100vw-1.5rem))] border border-ink bg-paper shadow-[0_18px_50px_-20px_rgba(23,20,18,0.5)]">
    <div class="flex items-center justify-between gap-3 border-b border-rule bg-ink px-4 py-2.5 text-paper">
        <p class="text-[10px] font-semibold uppercase tracking-[0.18em]">
            Compare <span data-compare-total class="text-paper/60">0/3</span>
        </p>

        <div class="flex items-center gap-3">
            <button type="button" data-compare-toggle class="text-[10px] uppercase tracking-[0.14em] text-paper/60 transition hover:text-white">
                Hide
            </button>
            <button type="button" data-compare-clear class="text-[10px] uppercase tracking-[0.14em] text-paper/60 transition hover:text-white">
                Clear
            </button>
        </div>
    </div>

    <div data-compare-body>
        <ul data-compare-slots class="space-y-3 px-4 py-3"></ul>

        <div class="border-t border-rule p-3">
            <button type="button" data-compare-open class="w-full bg-ink px-4 py-2.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-paper transition hover:bg-accent">
                Open comparison
            </button>
        </div>
    </div>
</div>

<dialog id="compare-dialog" data-dialog class="m-auto max-h-[88vh] w-[min(94vw,52rem)] overflow-y-auto border border-rule bg-paper p-0 text-ink" aria-labelledby="compare-title">
    <div class="flex items-start justify-between gap-4 border-b border-rule px-6 py-5">
        <div>
            <p class="kicker text-accent">Side by side</p>
            <h2 id="compare-title" class="mt-1 font-display text-3xl leading-none">The shortlist</h2>
        </div>

        <button type="button" data-dialog-close aria-label="Close comparison" class="grid size-9 shrink-0 place-items-center border border-rule text-lg leading-none text-muted transition hover:border-ink hover:text-ink">
            &times;
        </button>
    </div>

    <div data-compare-table class="px-6 py-5"></div>
</dialog>
