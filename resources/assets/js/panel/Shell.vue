<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import PanelLink from './PanelLink.vue';
import SearchPalette from './SearchPalette.vue';
import { dark, toggleTheme } from './theme.js';

const props = defineProps({ shell: { type: Object, required: true } });

const current = computed(() => props.shell.areas.find((area) => area.active) ?? props.shell.areas[0]);
const drawerOpen = ref(false);
const searching = ref(false);
const accountOpen = ref(false);
const account = ref(null);
const logoutForm = ref(null);
const token = ref('');
const shortcut = /Mac|iPhone|iPad/.test(navigator.platform) ? '⌘K' : 'Ctrl K';

function onKey(event) {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        searching.value = !searching.value;
    }

    if (event.key === 'Escape') {
        drawerOpen.value = false;
        accountOpen.value = false;
    }
}

function onPointer(event) {
    if (accountOpen.value && !account.value?.contains(event.target)) accountOpen.value = false;
}

// A form rather than a fetch, as it ends on a page that is not part of the admin area
function logout() {
    token.value = document.querySelector('meta[name="csrf-token"]').content;
    nextTick(() => logoutForm.value.submit());
}

watch(() => props.shell, () => {
    drawerOpen.value = false;
    accountOpen.value = false;
});

onMounted(() => {
    document.addEventListener('keydown', onKey);
    document.addEventListener('pointerdown', onPointer);
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKey);
    document.removeEventListener('pointerdown', onPointer);
});
</script>

<template>
    <div class="shell" :class="{ 'shell-open': drawerOpen, 'shell-single': current.pages.length < 2 }">

        <a class="shell-skip" href="#admin-content">Skip to the page</a>

        <nav class="shell-rail" aria-label="Areas">
            <a class="shell-brand" :href="shell.urls.home" :title="`View ${shell.site}`" :aria-label="`View ${shell.site}`">{{ shell.site.charAt(0).toUpperCase() }}</a>
            <PanelLink v-for="area in shell.areas" :key="area.name" :href="area.url" :vue="area.vue" class="shell-area" :class="{ active: area.active }" :aria-current="area.active ? 'true' : null">
                <i :class="`fas fa-${area.icon.replace(/^fa-/, '')}`" aria-hidden="true"></i>
                <span>{{ area.name }}</span>
                <span v-if="area.count" class="shell-count">{{ area.count }}<span class="shell-hidden"> waiting</span></span>
            </PanelLink>
        </nav>

        <aside class="shell-pages" :aria-label="`${current.name} pages`">
            <h2>{{ current.name }}</h2>
            <nav :aria-label="current.name">
                <PanelLink v-for="page in current.pages" :key="page.url" :href="page.url" :vue="page.vue" class="shell-page" :class="{ active: page.active }" :aria-current="page.active ? 'page' : null">
                    {{ page.name }}
                    <span v-if="page.count" class="shell-count">{{ page.count }}<span class="shell-hidden"> waiting</span></span>
                </PanelLink>
            </nav>
        </aside>

        <button v-if="drawerOpen" type="button" class="shell-backdrop" aria-label="Close the menu" @click="drawerOpen = false"></button>

        <header class="shell-bar">
            <button v-if="current.pages.length > 1" type="button" class="shell-menu" :aria-expanded="drawerOpen" @click="drawerOpen = !drawerOpen">
                <i class="fas fa-bars" aria-hidden="true"></i><span>{{ current.pages.find((page) => page.active)?.name ?? current.name }}</span>
            </button>

            <button type="button" class="shell-search" @click="searching = true">
                <i class="fas fa-magnifying-glass" aria-hidden="true"></i><span>Search</span><kbd>{{ shortcut }}</kbd>
            </button>

            <div class="shell-tools">
                <button type="button" class="shell-tool" :aria-label="dark ? 'Use the light theme' : 'Use the dark theme'" @click="toggleTheme">
                    <i :class="`fas fa-${dark ? 'sun' : 'moon'}`" aria-hidden="true"></i>
                </button>

                <div ref="account" class="shell-account">
                    <button type="button" class="shell-tool" :aria-expanded="accountOpen" @click="accountOpen = !accountOpen">
                        <i class="fas fa-user" aria-hidden="true"></i><span class="shell-name">{{ shell.user.name }}</span>
                    </button>
                    <div v-if="accountOpen" class="shell-dropdown">
                        <p>{{ shell.user.name }}<small>{{ shell.user.level }}</small></p>
                        <PanelLink :href="shell.urls.profile">Your details</PanelLink>
                        <a :href="shell.urls.home">View the site</a>
                        <button type="button" @click="logout">Log out</button>
                    </div>
                </div>
            </div>
        </header>

        <form ref="logoutForm" :action="shell.urls.logout" method="post" hidden><input type="hidden" name="_token" :value="token"></form>

        <SearchPalette v-if="searching" :shell="shell" @close="searching = false" />
    </div>
</template>
