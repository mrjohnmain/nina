const DATE = new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
const DATE_TIME = new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
const NUMBER = new Intl.NumberFormat('en-GB', { maximumFractionDigits: 2 });
const COMPACT = new Intl.NumberFormat('en-GB', { notation: 'compact', maximumFractionDigits: 1 });
const LARGEST_SHOWN_IN_FULL = 10000;

export const date = (value) => (value ? DATE.format(new Date(value)) : '');
export const dateTime = (value) => (value ? DATE_TIME.format(new Date(value)) : '');
export const number = (value) => NUMBER.format(value ?? 0);
export const amount = (value, prefix) => prefix + (prefix ? Number(value).toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : number(value));
export const tick = (value, prefix) => prefix + (value >= LARGEST_SHOWN_IN_FULL ? COMPACT.format(value) : number(value));

/** A round number to end an axis at, whose half is also round */
export function ceiling(largest) {
    const size = 10 ** Math.max(0, Math.floor(Math.log10(Math.max(largest, 1))));

    return [2, 4, 6, 8, 10].find((multiple) => largest <= multiple * size) * size;
}

export const slug = (text) => (text ?? '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
