/**
 * Tiny localStorage-backed store shared by saves, compare and history.
 *
 * Everything is guest-first: no account, no cookie, no server round-trip.
 * Shapes are intentionally flat so a card can hand over its own payload.
 *
 * @typedef {{ slug: string, title: string, url: string, meta?: string, price?: string, tech?: string[] }} Entry
 */

const KEYS = {
    saved: 'tf:saved',
    compare: 'tf:compare',
    history: 'tf:history',
};

const COMPARE_LIMIT = 3;

function read(key) {
    try {
        const raw = localStorage.getItem(key);

        return raw ? JSON.parse(raw) : [];
    } catch {
        return [];
    }
}

function write(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch {
        /* storage full or disabled — degrade silently */
    }

    document.dispatchEvent(new CustomEvent('tf:store', { detail: { key } }));
}

export const store = {
    saved() {
        return read(KEYS.saved);
    },

    isSaved(slug) {
        return read(KEYS.saved).some((entry) => entry.slug === slug);
    },

    toggleSave(entry) {
        const saved = read(KEYS.saved);
        const exists = saved.some((item) => item.slug === entry.slug);

        write(
            KEYS.saved,
            exists ? saved.filter((item) => item.slug !== entry.slug) : [entry, ...saved],
        );

        return !exists;
    },

    compare() {
        return read(KEYS.compare);
    },

    inCompare(slug) {
        return read(KEYS.compare).some((entry) => entry.slug === slug);
    },

    toggleCompare(entry) {
        const items = read(KEYS.compare);
        const exists = items.some((item) => item.slug === entry.slug);

        if (exists) {
            write(KEYS.compare, items.filter((item) => item.slug !== entry.slug));

            return false;
        }

        if (items.length >= COMPARE_LIMIT) {
            return 'full';
        }

        write(KEYS.compare, [...items, entry]);

        return true;
    },

    clearCompare() {
        write(KEYS.compare, []);
    },

    remember(entry) {
        const history = read(KEYS.history).filter((item) => item.url !== entry.url);

        write(KEYS.history, [{ ...entry, ts: Date.now() }, ...history].slice(0, 24));
    },

    history() {
        return read(KEYS.history);
    },
};

export { COMPARE_LIMIT };

if (typeof window !== 'undefined') {
    window.addEventListener('storage', (event) => {
        if (event.key && event.key.startsWith('tf:')) {
            document.dispatchEvent(new CustomEvent('tf:store', { detail: { key: event.key } }));
        }
    });
}
