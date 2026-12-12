import { ref } from 'vue';

const STORED = 'nina-admin-theme';
const current = () => document.documentElement.getAttribute('data-bs-theme') === 'dark';

/** Set by admin/common/theme.blade.php before anything is drawn. It follows the computer until someone chooses */
export const dark = ref(current());

export function toggleTheme() {
    const theme = dark.value ? 'light' : 'dark';

    try { localStorage.setItem(STORED, theme); } catch { /* Not kept in a private window */ }

    document.documentElement.setAttribute('data-bs-theme', theme);
    dark.value = current();
}
