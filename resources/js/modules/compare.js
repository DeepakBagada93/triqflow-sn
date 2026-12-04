import { COMPARE_LIMIT, store } from './store.js';

/**
 * A three-up comparison tray built entirely from local payloads.
 * No backend call: the tray is a reading aid, not a checkout.
 */
function payloadFrom(button) {
    try {
        return JSON.parse(button.dataset.comparePayload ?? 'null');
    } catch {
        return null;
    }
}

const ROWS = [
    ['Category', (entry) => entry.category],
    ['Type', (entry) => entry.type],
    ['Price', (entry) => entry.price],
    ['Stack', (entry) => (entry.tech ?? []).join(', ')],
    ['Format', (entry) => entry.format],
    ['Licence', (entry) => entry.licence],
    ['Updated', (entry) => entry.updated],
];

function renderTray() {
    const tray = document.querySelector('[data-compare-tray]');

    if (!tray) {
        return;
    }

    const items = store.compare();
    tray.hidden = items.length === 0;

    if (!items.length) {
        return;
    }

    const slots = items
        .map(
            (entry) => `
                <li class="flex items-start justify-between gap-2 border-l-2 border-accent pl-3">
                    <div class="min-w-0">
                        <a href="${entry.url}" class="line-clamp-2 text-[13px] font-medium leading-snug hover:text-accent">${entry.title}</a>
                        <p class="mt-0.5 text-[10px] uppercase tracking-[0.14em] text-muted">${entry.price ?? ''}</p>
                    </div>
                    <button type="button" data-compare-remove="${entry.slug}" aria-label="Remove ${entry.title} from comparison"
                        class="shrink-0 text-muted transition hover:text-ink">&times;</button>
                </li>`,
        )
        .join('');

    tray.querySelector('[data-compare-slots]').innerHTML = slots;
    tray.querySelector('[data-compare-total]').textContent = `${items.length}/${COMPARE_LIMIT}`;
    tray.classList.add('tray-enter');

    // On a phone the tray would cover the article; start it collapsed.
    if (window.innerWidth < 640 && tray.dataset.collapsed === undefined) {
        tray.dataset.collapsed = 'true';
    }
}

function applyCollapsed(tray) {
    const collapsed = tray.dataset.collapsed === 'true';
    const body = tray.querySelector('[data-compare-body]');
    const toggle = tray.querySelector('[data-compare-toggle]');

    if (body) {
        body.hidden = collapsed;
    }

    if (toggle) {
        toggle.textContent = collapsed ? 'Show' : 'Hide';
    }
}

function renderDialog() {
    const body = document.querySelector('[data-compare-table]');

    if (!body) {
        return;
    }

    const items = store.compare();

    if (!items.length) {
        body.innerHTML = '<p class="text-sm text-muted">Nothing to compare yet.</p>';

        return;
    }

    // A three-column table is unreadable on a phone, so below `sm` each item
    // becomes its own spec sheet. Same data, no horizontal scrolling in a modal.
    const stacked = items
        .map(
            (entry) => `
            <section class="border-t border-rule py-5 first:border-t-0 first:pt-0">
                <a href="${entry.url}" class="font-display text-2xl leading-tight hover:text-accent">${entry.title}</a>
                <dl class="mt-3 space-y-2">
                    ${ROWS.map(
                        ([label, getter]) => `
                        <div class="flex items-start justify-between gap-4 border-b border-rule pb-2 last:border-b-0 last:pb-0">
                            <dt class="shrink-0 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">${label}</dt>
                            <dd class="text-right text-sm text-ink-soft">${getter(entry) ?? '—'}</dd>
                        </div>`,
                    ).join('')}
                </dl>
            </section>`,
        )
        .join('');

    const head = `<thead><tr><th class="w-28"></th>${items
        .map(
            (entry) =>
                `<th class="px-4 pb-3 text-left align-bottom font-display text-lg font-normal leading-tight"><a href="${entry.url}" class="hover:text-accent">${entry.title}</a></th>`,
        )
        .join('')}</tr></thead>`;

    const rows = ROWS.map(
        ([label, getter]) => `
            <tr class="border-t border-rule">
                <th class="py-3 pr-4 text-left text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">${label}</th>
                ${items.map((entry) => `<td class="py-3 pr-4 align-top text-sm text-ink-soft">${getter(entry) ?? '—'}</td>`).join('')}
            </tr>`,
    ).join('');

    body.innerHTML = `
        <div class="sm:hidden">${stacked}</div>
        <div class="hidden overflow-x-auto sm:block"><table class="w-full min-w-[34rem]">${head}<tbody>${rows}</tbody></table></div>`;
}

export function initCompare() {
    const sync = () => {
        document.querySelectorAll('[data-compare]').forEach((button) => {
            const active = store.inCompare(button.dataset.compare);

            button.setAttribute('aria-pressed', active ? 'true' : 'false');
            button.classList.toggle('is-active', active);
        });

        renderTray();
        renderDialog();

        const tray = document.querySelector('[data-compare-tray]');

        if (tray) {
            applyCollapsed(tray);
        }
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-compare]');

        if (!button) {
            return;
        }

        event.preventDefault();

        const payload = payloadFrom(button);

        if (!payload) {
            return;
        }

        const result = store.toggleCompare(payload);

        if (result === 'full') {
            button.title = `Comparison holds ${COMPARE_LIMIT} items. Remove one first.`;
            button.classList.add('shake');
            window.setTimeout(() => button.classList.remove('shake'), 400);
        }
    });

    document.addEventListener('click', (event) => {
        const remove = event.target.closest('[data-compare-remove]');

        if (remove) {
            const entry = store.compare().find((item) => item.slug === remove.dataset.compareRemove);

            if (entry) {
                store.toggleCompare(entry);
            }

            return;
        }

        if (event.target.closest('[data-compare-clear]')) {
            store.clearCompare();
        }

        if (event.target.closest('[data-compare-toggle]')) {
            const tray = document.querySelector('[data-compare-tray]');

            if (tray) {
                tray.dataset.collapsed = tray.dataset.collapsed === 'true' ? 'false' : 'true';
                applyCollapsed(tray);
            }
        }

        if (event.target.closest('[data-compare-open]')) {
            const dialog = document.getElementById('compare-dialog');

            dialog?.showModal();
        }
    });

    document.addEventListener('tf:store', sync);
    sync();
}
