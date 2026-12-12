import { reactive } from 'vue';

const SHOWN_FOR = 5000;
let next = 1;

export const toasts = reactive([]);

export function toast(text, bad = false) {
    const id = next++;

    toasts.push({ id, text, bad });
    setTimeout(() => dismiss(id), bad ? SHOWN_FOR * 2 : SHOWN_FOR);
}

export function dismiss(id) {
    const index = toasts.findIndex((one) => one.id === id);

    if (index !== -1) toasts.splice(index, 1);
}
