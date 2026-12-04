import { store } from './store.js';

/**
 * Reading progress + scroll reveal + active section highlighting.
 * All of it is optional polish: pages read fine without this module.
 */
export function initProgress() {
    const bar = document.querySelector('[data-progress]');

    if (!bar) {
        return;
    }

    let frame = 0;

    const update = () => {
        frame = 0;

        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = scrollable > 0 ? window.scrollY / scrollable : 0;

        bar.style.width = `${Math.min(100, Math.max(0, ratio * 100))}%`;
    };

    update();

    window.addEventListener(
        'scroll',
        () => {
            if (!frame) {
                frame = requestAnimationFrame(update);
            }
        },
        { passive: true },
    );

    window.addEventListener('resize', update);
}

export function initReveal() {
    const items = document.querySelectorAll('.reveal');

    if (!items.length) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        items.forEach((item) => item.classList.add('is-visible'));

        return;
    }

    document.documentElement.classList.add('js-reveal');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.08 },
    );

    items.forEach((item) => observer.observe(item));
}

export function initHistory() {
    const main = document.querySelector('main');

    if (!main) {
        return;
    }

    const title =
        document.querySelector('[data-history-title]')?.dataset.historyTitle ||
        document.title.split('—')[0].trim();

    if (!title) {
        return;
    }

    store.remember({
        url: window.location.pathname,
        title,
        meta: document.querySelector('[data-history-meta]')?.dataset.historyMeta || '',
    });
}
