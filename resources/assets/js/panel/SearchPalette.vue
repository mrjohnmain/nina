<script setup>
import { computed, inject, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { http } from './http.js';

const DELAY = 200;

const props = defineProps({ shell: { type: Object, required: true } });
const emit = defineEmits(['close']);

const insidePanel = inject('insidePanel', false);
const dialog = ref(null);
const list = ref(null);
const term = ref('');
const records = ref([]);
const failed = ref(false);
const loading = ref(false);
const chosen = ref(0);
let timer;
let request;

const pages = computed(() => {
    const wanted = term.value.trim().toLowerCase();
    const all = props.shell.areas.flatMap((area) => area.pages.map((page) => ({ ...page, kind: area.name })));

    return wanted ? all.filter((page) => `${page.kind} ${page.name}`.toLowerCase().includes(wanted)) : all;
});

const results = computed(() => [...pages.value, ...records.value]);

watch(term, (value) => {
    clearTimeout(timer);
    request?.abort();
    chosen.value = 0;
    records.value = [];
    failed.value = false;
    loading.value = Boolean(value.trim());

    if (!value.trim()) return;

    timer = setTimeout(async () => {
        request = new AbortController();

        try {
            records.value = (await http(`${props.shell.urls.search}?search_term=${encodeURIComponent(value.trim())}`, { signal: request.signal })).data;
            loading.value = false;
        } catch (error) {
            if (error.name === 'AbortError') return;

            records.value = [];
            failed.value = true;
            loading.value = false;
        }
    }, DELAY);
});

function move(step) {
    if (!results.value.length) return;

    chosen.value = (chosen.value + step + results.value.length) % results.value.length;
    nextTick(() => list.value?.querySelector('[aria-selected="true"]')?.scrollIntoView({ block: 'nearest' }));
}

function open(result) {
    if (!result) return;

    emit('close');

    if (result.vue && insidePanel) router.visit(result.url);
    else window.location.assign(result.url);
}

onMounted(() => dialog.value.showModal());
onBeforeUnmount(() => {
    clearTimeout(timer);
    request?.abort();
});
</script>

<template>
    <dialog ref="dialog" class="palette" aria-label="Search" @close="emit('close')" @click="$event.target === dialog && dialog.close()">
        <div class="palette-body">
            <label class="palette-input">
                <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                <input
                    v-model="term" type="text" autofocus autocomplete="off" placeholder="Find a page or record" aria-label="Find a page or record"
                    role="combobox" aria-expanded="true" aria-controls="palette-results" :aria-activedescendant="results.length ? `palette-${chosen}` : null"
                    @keydown.down.prevent="move(1)" @keydown.up.prevent="move(-1)" @keydown.enter.prevent="open(results[chosen])"
                >
                <button type="button" class="palette-close" aria-label="Close" @click="dialog.close()"><i class="fas fa-xmark" aria-hidden="true"></i></button>
            </label>

            <ul id="palette-results" ref="list" role="listbox" aria-label="Results">
                <li
                    v-for="(result, index) in results" :id="`palette-${index}`" :key="result.url + result.name" role="option" :aria-selected="index === chosen"
                    @pointermove="chosen = index" @click="open(result)"
                >
                    <span>{{ result.name }}<small v-if="result.detail">{{ result.detail }}</small></span>
                    <em>{{ result.kind }}</em>
                </li>
            </ul>

            <p v-if="failed" role="status">The search did not work. Please try again.</p>
            <p v-else-if="!results.length && !loading" role="status">Nothing matches “{{ term }}”.</p>
        </div>
    </dialog>
</template>
