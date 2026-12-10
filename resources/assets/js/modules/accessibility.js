/*
 * Fills in what assistive technology needs across Nina's forms and icon buttons, and those
 * in sites' own views. It watches for changes because most forms load into modals.
 */
let generatedIds = 0;

function labelFormControls(root) {
    root.querySelectorAll('label:not([for])').forEach((label) => {
        if (label.querySelector('input, select, textarea')) {
            return;
        }

        const container = label.closest('.form-group, .mb-3') || label.parentElement;
        const control = container?.querySelector('input:not([type=hidden]), select, textarea');

        if (control) {
            control.id = control.id || `nina-field-${++generatedIds}`;
            label.htmlFor = control.id;
        }
    });
}

function nameIconButtons(root) {
    root.querySelectorAll('a[title], button[title]').forEach((element) => {
        if (!element.hasAttribute('aria-label') && !element.textContent.trim()) {
            element.setAttribute('aria-label', element.getAttribute('title'));
        }
    });
}

export function improveAccessibility(root = document) {
    labelFormControls(root);
    nameIconButtons(root);
}

document.addEventListener('DOMContentLoaded', () => {
    improveAccessibility();

    let pending = false;

    new MutationObserver(() => {
        if (!pending) {
            pending = true;
            requestAnimationFrame(() => {
                pending = false;
                improveAccessibility();
            });
        }
    }).observe(document.body, { childList: true, subtree: true });
});
