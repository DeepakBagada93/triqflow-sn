/**
 * Instant filtering over the cards already on the page.
 *
 * The server owns the real query (shareable URLs, pagination, SEO).
 * This layer only narrows what is visible and reports an honest count.
 */
export function initFilters() {
    const root = document.querySelector('[data-catalogue]');

    if (!root) {
        return;
    }

    const input = document.querySelector('[data-instant-filter]');
    const count = document.querySelector('[data-filter-count]');
    const empty = document.querySelector('[data-filter-empty]');
    const cards = [...root.querySelectorAll('[data-catalogue-card]')];

    const apply = () => {
        const term = (input?.value ?? '').trim().toLowerCase();
        let visible = 0;

        cards.forEach((card) => {
            const haystack = (card.dataset.search ?? '').toLowerCase();
            const match = term === '' || haystack.includes(term);

            card.hidden = !match;

            if (match) {
                visible += 1;
            }
        });

        if (count) {
            count.textContent = term === '' ? `${cards.length} listings` : `${visible} of ${cards.length} shown`;
        }

        if (empty) {
            empty.hidden = visible > 0;
        }
    };

    input?.addEventListener('input', apply);

    document.querySelectorAll('[data-instant-clear]').forEach((button) => {
        button.addEventListener('click', () => {
            if (input) {
                input.value = '';
            }

            apply();
            input?.focus();
        });
    });

    // Auto-submit the sort control so the URL stays authoritative.
    document.querySelectorAll('[data-autosubmit]').forEach((control) => {
        control.addEventListener('change', () => control.form?.requestSubmit());
    });

    apply();
}

/**
 * Copy-to-clipboard with a real confirmation state.
 */
export function initCopy() {
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-copy]');

        if (!button) {
            return;
        }

        const target = document.querySelector(button.dataset.copy);
        const text = target?.textContent?.trim() ?? button.dataset.copyText ?? '';

        if (!text) {
            return;
        }

        try {
            await navigator.clipboard.writeText(text);
        } catch {
            return;
        }

        const original = button.textContent;
        button.textContent = 'Copied';
        button.classList.add('text-accent');

        window.setTimeout(() => {
            button.textContent = original;
            button.classList.remove('text-accent');
        }, 1600);
    });
}

/**
 * Newsletter module that appears after meaningful scroll, once per session.
 */
export function initScrollCapture() {
    const panel = document.querySelector('[data-scroll-capture]');

    if (!panel) {
        return;
    }

    const key = `tf:capture:${window.location.pathname}`;

    if (sessionStorage.getItem(key)) {
        return;
    }

    const reveal = () => {
        panel.hidden = false;
        panel.classList.add('tray-enter');
        sessionStorage.setItem(key, '1');
        window.removeEventListener('scroll', onScroll);
    };

    let fired = false;

    const onScroll = () => {
        if (fired) {
            return;
        }

        const ratio = window.scrollY / (document.documentElement.scrollHeight - window.innerHeight);

        if (ratio > 0.55) {
            fired = true;
            reveal();
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
}
