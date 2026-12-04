/**
 * ⌘K command palette.
 *
 * Queries the server for real matches (no shipped index to go stale) and
 * falls back to static destinations when the field is empty.
 */
const STATIC_LINKS = [
    { title: 'Workflow library', url: '/workflows', meta: 'Browse' },
    { title: 'MCP directory', url: '/mcp-directory', meta: 'Browse' },
    { title: 'Free directory', url: '/free-directory', meta: 'Browse' },
    { title: 'The desk — news & teardowns', url: '/news', meta: 'Read' },
    { title: 'Saved items', url: '/saved', meta: 'Your list' },
    { title: 'The TriqFlow standard', url: '/standards', meta: 'About' },
    { title: 'Sponsor the desk', url: '/sponsor', meta: 'Partner' },
];

let controller = null;

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[char]);
}

function highlightText(value, term) {
    const safe = escapeHtml(value);

    if (!term || term.length < 2) {
        return safe;
    }

    const escapedTerm = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

    return safe.replace(new RegExp(`(${escapedTerm})`, 'gi'), '<mark class="bg-accent-soft font-semibold text-ink">$1</mark>');
}

function renderGroup(label, items, term = '') {
    if (!items.length) {
        return '';
    }

    const rows = items
        .map(
            (item) => `
            <a href="${item.url}" data-palette-item
                class="flex items-center justify-between gap-4 px-4 py-2.5 text-sm transition data-[active=true]:bg-accent-soft">
                <span class="min-w-0 truncate">${highlightText(item.title, term)}</span>
                <span class="shrink-0 text-[10px] uppercase tracking-[0.14em] text-muted">${escapeHtml(item.meta ?? '')}</span>
            </a>`,
        )
        .join('');

    return `
        <div class="border-b border-rule py-2 last:border-b-0">
            <p class="px-4 pb-1 pt-2 text-[9px] font-semibold uppercase tracking-[0.22em] text-muted">${label}</p>
            ${rows}
        </div>`;
}

export function initPalette() {
    const dialog = document.getElementById('palette');
    const input = document.querySelector('[data-palette-input]');
    const results = document.querySelector('[data-palette-results]');

    if (!dialog || !input || !results) {
        return;
    }

    let timer = null;

    const setStatic = () => {
        results.innerHTML = renderGroup('Go to', STATIC_LINKS);
    };

    const search = async (term) => {
        if (term.length < 2) {
            setStatic();

            return;
        }

        controller?.abort();
        controller = new AbortController();

        try {
            const response = await fetch(`/api/palette?q=${encodeURIComponent(term)}`, {
                signal: controller.signal,
                headers: { Accept: 'application/json' },
            });

            const data = await response.json();
            const html =
                renderGroup('Listings', data.listings, term) +
                renderGroup('From the desk', data.posts, term) +
                renderGroup('Categories', data.categories, term);

            results.innerHTML =
                html ||
                `<p class="px-4 py-8 text-center text-sm text-muted">Nothing matched “${escapeHtml(term)}”.</p>`;
        } catch (error) {
            if (error.name !== 'AbortError') {
                results.innerHTML =
                    '<p class="px-4 py-8 text-center text-sm text-muted">Search is unavailable right now.</p>';
            }
        }
    };

    const open = () => {
        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        }

        input.value = '';
        setStatic();
        window.requestAnimationFrame(() => input.focus());
    };

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-palette-open]')) {
            event.preventDefault();
            open();
        }
    });

    document.addEventListener('keydown', (event) => {
        const tag = event.target.tagName;

        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            open();

            return;
        }

        if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(tag)) {
            event.preventDefault();
            open();

            return;
        }

        if (!dialog.open) {
            return;
        }

        const items = [...results.querySelectorAll('[data-palette-item]')];
        const current = items.findIndex((item) => item.dataset.active === 'true');

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();

            if (!items.length) {
                return;
            }

            const next =
                event.key === 'ArrowDown'
                    ? (current + 1) % items.length
                    : (current - 1 + items.length) % items.length;

            items.forEach((item) => item.removeAttribute('data-active'));
            items[next].setAttribute('data-active', 'true');
            items[next].scrollIntoView({ block: 'nearest' });
        }

        if (event.key === 'Enter' && current >= 0) {
            event.preventDefault();
            items[current].click();
        }
    });

    input.addEventListener('input', () => {
        window.clearTimeout(timer);

        const term = input.value.trim();

        timer = window.setTimeout(() => search(term), 160);
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-palette-close]')) {
            dialog.close();
        }
    });
}
