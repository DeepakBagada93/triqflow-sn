import { store } from './store.js';

/**
 * Guest-first saving. Buttons carry their own payload so the same markup
 * works on cards, the detail page and the saved page itself.
 */
function payloadFrom(button) {
    const raw = button.dataset.savePayload;

    if (!raw) {
        return null;
    }

    try {
        return JSON.parse(raw);
    } catch {
        return null;
    }
}

function refreshCounts() {
    const saved = store.saved();
    const compare = store.compare();

    document.querySelectorAll('[data-saved-count]').forEach((node) => {
        node.textContent = saved.length;
        node.hidden = saved.length === 0;
    });

    document.querySelectorAll('[data-compare-count]').forEach((node) => {
        node.textContent = compare.length;
        node.hidden = compare.length === 0;
    });
}

export function initSaves() {
    const sync = () => {
        document.querySelectorAll('[data-save]').forEach((button) => {
            const slug = button.dataset.save;
            const active = store.isSaved(slug);

            button.setAttribute('aria-pressed', active ? 'true' : 'false');
            button.classList.toggle('is-saved', active);

            const label = button.querySelector('[data-save-label]');

            if (label) {
                label.textContent = active ? 'Saved' : 'Save';
            }
        });

        refreshCounts();
        renderSavedList();
        renderHistory();
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-save]');

        if (!button) {
            return;
        }

        event.preventDefault();

        const payload = payloadFrom(button);

        if (!payload) {
            return;
        }

        const active = store.toggleSave(payload);

        button.setAttribute('aria-pressed', active ? 'true' : 'false');
        sync();
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-saved-clear]')) {
            store.saved().forEach((entry) => store.toggleSave(entry));
            sync();
        }

        const exportBtn = event.target.closest('[data-saved-export]');
        if (exportBtn) {
            exportSaved(exportBtn.dataset.savedExport);
        }
    });

    document.addEventListener('tf:store', sync);
    sync();
}

function renderSavedList() {
    const list = document.querySelector('[data-saved-list]');

    if (!list) {
        return;
    }

    const saved = store.saved();
    const empty = document.querySelector('[data-saved-empty]');

    list.innerHTML = '';

    if (empty) {
        empty.hidden = saved.length > 0;
    }

    saved.forEach((entry) => {
        const item = document.createElement('li');
        item.className = 'flex flex-wrap items-baseline justify-between gap-3 border-b border-rule py-5';

        const tech = Array.isArray(entry.tech) && entry.tech.length
            ? `<p class="mt-1 text-[10px] uppercase tracking-[0.16em] text-muted">${entry.tech.slice(0, 3).join(' · ')}</p>`
            : '';

        item.innerHTML = `
            <div class="min-w-0">
                <a href="${entry.url}" class="font-display text-2xl leading-tight hover:text-accent">${entry.title}</a>
                <p class="mt-1 text-[11px] uppercase tracking-[0.16em] text-muted">${entry.meta ?? ''}</p>
                ${tech}
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm font-semibold tabular-nums">${entry.price ?? ''}</span>
                <button type="button" data-save="${entry.slug}" data-save-payload='${JSON.stringify(entry).replace(/'/g, '&#39;')}'
                    class="border border-rule px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted transition hover:border-ink hover:text-ink">
                    Remove
                </button>
            </div>
        `;

        list.appendChild(item);
    });
}

function renderHistory() {
    const list = document.querySelector('[data-history-list]');

    if (!list) {
        return;
    }

    const history = store.history().filter((entry) => entry.url !== window.location.pathname);
    const empty = document.querySelector('[data-history-empty]');

    if (empty) {
        empty.hidden = history.length > 0;
    }

    list.innerHTML = history
        .slice(0, 8)
        .map(
            (entry) => `
            <li class="py-3">
                <a href="${entry.url}" class="block hover:text-accent">
                    <span class="line-clamp-1 block text-sm">${entry.title}</span>
                    <span class="mt-0.5 block text-[10px] uppercase tracking-[0.14em] text-muted">${entry.meta ?? ''}</span>
                </a>
            </li>`,
        )
        .join('');
}

function exportSaved(format) {
    const saved = store.saved();
    if (!saved.length) {
        return;
    }

    let content = '';
    let mime = 'text/plain;charset=utf-8';
    let ext = 'txt';

    if (format === 'csv') {
        const escapeCsv = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;
        const rows = [['Title', 'Meta', 'Price', 'Tech', 'URL']];
        saved.forEach((item) => {
            rows.push([
                item.title,
                item.meta ?? '',
                item.price ?? '',
                Array.isArray(item.tech) ? item.tech.join('; ') : '',
                window.location.origin + item.url,
            ]);
        });
        content = rows.map((row) => row.map(escapeCsv).join(',')).join('\n');
        mime = 'text/csv;charset=utf-8';
        ext = 'csv';
    } else {
        const lines = ['# TriqFlow Saved Shortlist', ''];
        saved.forEach((item, idx) => {
            const tech = Array.isArray(item.tech) && item.tech.length ? ` (${item.tech.join(', ')})` : '';
            lines.push(`${idx + 1}. [${item.title}](${window.location.origin}${item.url}) — ${item.price ?? 'Free'}${tech}`);
        });
        content = lines.join('\n');
        mime = 'text/markdown;charset=utf-8';
        ext = 'md';
    }

    const blob = new Blob([content], { type: mime });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `triqflow-shortlist.${ext}`;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
}
