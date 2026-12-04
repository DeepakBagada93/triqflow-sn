/**
 * TriqFlow storefront entry point.
 *
 * Dependency-free by design: the editorial pages must render useful
 * content before any of this runs. Every module is progressive
 * enhancement, so nothing is hidden behind a loading state.
 */
import { initCompare } from './modules/compare.js';
import { initCopy, initFilters, initScrollCapture } from './modules/filters.js';
import { initPalette } from './modules/palette.js';
import { initHistory, initProgress, initReveal } from './modules/reading.js';
import { initSaves } from './modules/saves.js';

function initDialogs() {
    document.querySelectorAll('[data-dialog-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const dialog = document.getElementById(trigger.dataset.dialogOpen);

            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('dialog[data-dialog]').forEach((dialog) => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        dialog.querySelectorAll('[data-dialog-close]').forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });
    });
}

initDialogs();
initProgress();
initReveal();
initSaves();
initCompare();
initPalette();
initFilters();
initCopy();
initScrollCapture();
initHistory();
