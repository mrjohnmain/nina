<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, reactive, ref, watch } from 'vue';
import ActionButton from '../ActionButton.vue';
import PageTabs from '../PageTabs.vue';
import { date, dateTime, number } from '../format.js';

const DELAY = 300;

const props = defineProps({
    title: String, noun: String, nouns: String, description: String, columns: Array, filters: Array, state: Object, searchable: Boolean, reorder: Object,
    actions: Array, tabs: Array, back: Array, urls: Object, records: Object,
});

const state = reactive({ ...props.state });
const loading = ref(false);
const dragging = ref(null);
const target = ref(null);
let timer;

const narrowed = computed(() => props.state.search || props.state.filter);

// What is on the page, which runs ahead of the server while it is being put in order
const rows = ref([]);
watch(() => props.records, () => { rows.value = props.records.data; }, { immediate: true });

function load(now = true) {
    clearTimeout(timer);
    timer = setTimeout(() => router.get(props.urls.index, Object.fromEntries(Object.entries(state).filter(([, value]) => value)), {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ['records', 'state', 'reorder'],
        onStart: () => { loading.value = true; },
        onFinish: () => { loading.value = false; },
    }), now ? 0 : DELAY);
}

watch(() => state.search, () => load(false));

function filter(key) {
    state.filter = key;
    load();
}

function sort(column) {
    state.direction = state.sort === column.key && state.direction === 'asc' ? 'desc' : 'asc';
    state.sort = column.key;
    load();
}

const sorted = (column) => (column.sortable !== false && props.state.sort === column.key ? { asc: 'ascending', desc: 'descending' }[props.state.direction] : null);

// The whole row can be clicked, but not at the cost of selecting text or opening a link in a new tab
function open(event, record) {
    if (record.url && !event.target.closest('a, button, dialog') && !window.getSelection().toString()) router.visit(record.url);
}

const buttons = (record) => [...record.actions, ...(record.delete ? [{ name: 'Delete', icon: 'trash', method: 'delete', url: record.delete, confirm: `Delete ${record.name}? It will no longer be on the site or in this list.` + (record.deleteWarning ? ' ' + record.deleteWarning : '') }] : [])];

function place(id, index) {
    const record = rows.value.find((one) => one.id === id);
    const others = rows.value.filter((one) => one.id !== id);

    rows.value = [...others.slice(0, index), record, ...others.slice(index)];
    router.post(props.reorder.url, { [props.reorder.name]: rows.value.map((one) => one.id) }, { preserveState: true, preserveScroll: true });
}

function move(record, step, event) {
    const button = event.currentTarget;

    place(record.id, rows.value.indexOf(record) + step);
    nextTick(() => (button.disabled ? button.parentElement.querySelector('button:not(:disabled)') : button).focus());
}

function drop() {
    if (dragging.value && target.value && dragging.value !== target.value) place(dragging.value, rows.value.findIndex((one) => one.id === target.value));

    dragging.value = null;
    target.value = null;
}

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <header class="page-head">
        <div>
            <Link v-if="back" :href="back[1]" class="back"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ back[0] }}</Link>
            <h1>{{ title }}</h1>
            <p v-if="description" v-html="description"></p>
        </div>
        <div class="actions">
            <ActionButton v-for="action in actions" :key="action.url" :action="action" />
            <Link v-if="urls.create" :href="urls.create" class="button primary"><i class="fas fa-plus" aria-hidden="true"></i> New {{ noun }}</Link>
        </div>
    </header>

    <PageTabs :tabs="tabs" />

    <section class="card table-card" :aria-label="title" :aria-busy="loading">
        <div v-if="filters.length || searchable" class="table-tools">
            <div v-if="filters.length" class="segments" role="group" aria-label="Show">
                <button type="button" :aria-pressed="!state.filter" @click="filter(null)">All</button>
                <button v-for="one in filters" :key="one.key" type="button" :aria-pressed="state.filter === one.key" @click="filter(one.key)">{{ one.name }}</button>
            </div>
            <label v-if="searchable" class="search-box">
                <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                <input v-model="state.search" type="search" :placeholder="`Search ${nouns}`" :aria-label="`Search ${nouns}`">
            </label>
        </div>

        <table v-if="rows.length" class="records">
            <thead>
                <tr>
                    <th v-if="reorder" scope="col"><span class="shell-hidden">Order</span></th>
                    <th v-for="column in columns" :key="column.key" scope="col" :class="`cell-${column.type ?? 'text'}`" :aria-sort="sorted(column)">
                        <button v-if="column.sortable !== false" type="button" @click="sort(column)">
                            {{ column.label }}
                            <i :class="`fas fa-${sorted(column) === 'ascending' ? 'arrow-up' : sorted(column) === 'descending' ? 'arrow-down' : 'sort'}`" aria-hidden="true"></i>
                        </button>
                        <template v-else>{{ column.label }}</template>
                    </th>
                    <th scope="col"><span class="shell-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="(record, position) in rows" :key="record.id" :class="{ clickable: record.url, dragged: dragging === record.id, target: dragging && target === record.id && target !== dragging }"
                    @click="open($event, record)" @dragover.prevent="target = record.id" @drop.prevent="drop"
                >
                    <td v-if="reorder" class="cell-order">
                        <span draggable="true" class="widget-handle" title="Drag to move" aria-hidden="true" @dragstart="dragging = record.id" @dragend="dragging = target = null"><i class="fas fa-grip-vertical"></i></span>
                        <button type="button" class="icon-button" :disabled="position === 0" :aria-label="`Move ${record.name} up`" @click="move(record, -1, $event)"><i class="fas fa-arrow-up" aria-hidden="true"></i></button>
                        <button type="button" class="icon-button" :disabled="position === rows.length - 1" :aria-label="`Move ${record.name} down`" @click="move(record, 1, $event)"><i class="fas fa-arrow-down" aria-hidden="true"></i></button>
                    </td>
                    <td v-for="(column, index) in columns" :key="column.key" :class="[`cell-${column.type ?? 'text'}`, { 'cell-main': index === 0 }]" :data-label="index ? column.label : null">
                        <Link v-if="index === 0 && record.url" :href="record.url">{{ record.cells[column.key] || 'Untitled' }}</Link>
                        <span v-else-if="column.type === 'badge'" class="badge-note" :class="record.cells[column.key][1]">{{ record.cells[column.key][0] }}</span>
                        <time v-else-if="['date', 'datetime'].includes(column.type)" :datetime="record.cells[column.key]" :title="dateTime(record.cells[column.key])">{{ (column.type === 'date' ? date : dateTime)(record.cells[column.key]) || column.empty || 'Never' }}</time>
                        <span v-else-if="column.type === 'boolean'" class="badge-note" :class="record.cells[column.key] ? 'good' : 'neutral'">{{ record.cells[column.key] ? 'Yes' : 'No' }}</span>
                        <template v-else-if="column.type === 'number'">{{ record.cells[column.key] === null ? '' : number(record.cells[column.key]) }}</template>
                        <a v-else-if="column.type === 'link'" :href="record.cells[column.key][1]">{{ record.cells[column.key][0] }}</a>
                        <img v-else-if="column.type === 'image' && record.cells[column.key]" :src="record.cells[column.key]" alt="" loading="lazy">
                        <i v-else-if="column.type === 'image'" class="fas fa-image" title="None" aria-label="None" role="img"></i>
                        <template v-else>{{ record.cells[column.key] }}</template>
                    </td>
                    <td class="cell-actions">
                        <ActionButton v-for="action in buttons(record)" :key="action.url + action.method" :action="action" :about="record.name" icon-only />
                    </td>
                </tr>
            </tbody>
        </table>

        <div v-else class="empty">
            <template v-if="narrowed">
                <p>Nothing matches.</p>
                <button type="button" class="button" @click="state.search = ''; filter(null)">Show everything</button>
            </template>
            <template v-else>
                <p>There {{ noun === nouns ? 'is no' : 'are no' }} {{ nouns }} yet.</p>
                <Link v-if="urls.create" :href="urls.create" class="button primary">Add the first one</Link>
            </template>
        </div>

        <footer v-if="records.total" class="table-foot">
            <span>{{ number(records.from) }} to {{ number(records.to) }} of {{ number(records.total) }}</span>
            <nav v-if="records.last_page > 1" aria-label="Pages of the table">
                <component
                    :is="url ? Link : 'span'" v-for="[url, label, icon] in [[records.prev_page_url, 'Previous', 'chevron-left'], [records.next_page_url, 'Next', 'chevron-right']]"
                    :key="label" :href="url" class="button" :class="{ disabled: !url }" :aria-disabled="!url" v-bind="url ? { preserveScroll: true, preserveState: true } : {}"
                >
                    <i v-if="icon === 'chevron-left'" class="fas fa-chevron-left" aria-hidden="true"></i> {{ label }} <i v-if="icon === 'chevron-right'" class="fas fa-chevron-right" aria-hidden="true"></i>
                </component>
            </nav>
        </footer>
    </section>
</template>
