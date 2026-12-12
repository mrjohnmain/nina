import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import '@fortawesome/fontawesome-free/css/fontawesome.css';
import '@fortawesome/fontawesome-free/css/solid.css';
import './shell.css';
import './charts.css';
import './panel.css';
import Layout from './Layout.vue';
import { toast } from './toast.js';

const PAGE_EXPIRED = 419;
const pages = import.meta.glob('./pages/*.vue', { eager: true });
const site = document.title.split(' | ').pop();

let visiting;
router.on('start', (event) => { visiting = event.detail.visit; });

// Anything that is not one of these pages, such as a Blade view or the login page, is loaded in full
router.on('httpException', (event) => {
    event.preventDefault();

    const { response } = event.detail;
    const type = response.headers?.['content-type'] ?? '';

    if (response.status === PAGE_EXPIRED) {
        toast('You were away for a while, so that was not saved. Copy anything you need, then reload the page.', true);
    } else if (response.status >= 400) {
        toast(response.status === 403 ? 'You are not allowed to do that.' : 'Something went wrong. Please try again.', true);
    } else if (type.includes('text/html')) {
        window.location.assign(visiting?.method === 'get' ? visiting.url.href : window.location.href);
    } else {
        toast('Something went wrong. Please try again.', true);
    }
});

router.on('networkError', (event) => {
    event.preventDefault();
    toast('The site could not be reached. Check your connection and try again.', true);
});

createInertiaApp({
    title: (title) => `${title} | ${site}`,
    progress: { color: '#8fb4ff' },
    resolve: (name) => {
        const page = pages[`./pages/${name}.vue`];
        page.default.layout ??= Layout;

        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).provide('insidePanel', true).mount(el);
    },
});
