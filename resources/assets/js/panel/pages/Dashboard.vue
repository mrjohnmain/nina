<script setup>
import { router } from '@inertiajs/vue3';
import { computed, nextTick, ref, watch } from 'vue';
import ConfirmDialog from '../ConfirmDialog.vue';
import PanelLink from '../PanelLink.vue';
import { toast } from '../toast.js';
import Widget from '../widgets/Widget.vue';
import WidgetLibrary from '../widgets/WidgetLibrary.vue';

const SAVED_AT = '/admin/dashboard';
const STARTING_WIDTHS = { attention: 'full', figure: 'quarter', trend: 'half', columns: 'half', bars: 'third', table: 'half' };
const WIDTH_NAMES = { quarter: 'Quarter', third: 'Third', half: 'Half', full: 'Full width' };

/** Also the sales page, whose widgets are always the same, so it has no library */
const props = defineProps({ description: String, notices: { type: Array, default: () => [] }, title: String, range: String, ranges: Array, widgets: Array, library: Array, widths: Object, shortcuts: Array, notes: String });

const loading = ref(false);
const editing = ref(false);
const choosing = ref(false);
const resetting = ref(false);
const dragging = ref(null);
const target = ref(null);

// What is on the page, which runs ahead of the server while it is being changed
const layout = ref([]);
const follow = () => { layout.value = props.widgets.map(({ key, width }) => ({ key, width })); };
watch(() => props.widgets, follow, { immediate: true });

const shown = computed(() => layout.value.map((chosen) => ({
    ...(props.widgets.find((widget) => widget.key === chosen.key) ?? props.library?.find((widget) => widget.key === chosen.key)),
    ...chosen,
})));

function show(range) {
    router.get(window.location.pathname, { range }, {
        only: ['range', 'widgets'],
        preserveState: true,
        preserveScroll: true,
        replace: true,
        onStart: () => { loading.value = true; },
        onFinish: () => { loading.value = false; },
    });
}

const options = {
    only: ['widgets'],
    preserveState: true,
    preserveScroll: true,
    onError: () => {
        toast('That could not be saved.', true);
        follow();
    },
};

const save = () => router.put(SAVED_AT, { widgets: layout.value }, options);

function add(widget) {
    layout.value = [...layout.value, { key: widget.key, width: STARTING_WIDTHS[widget.type] }];
    save();
}

function remove(key) {
    layout.value = layout.value.filter((widget) => widget.key !== key);
    save();
}

function resize(key, width) {
    layout.value = layout.value.map((widget) => (widget.key === key ? { key, width } : widget));
    save();
}

function place(key, index) {
    const widget = layout.value.find((one) => one.key === key);
    const others = layout.value.filter((one) => one.key !== key);
    layout.value = [...others.slice(0, index), widget, ...others.slice(index)];
}

function move(key, step, event) {
    const button = event.currentTarget;

    place(key, layout.value.findIndex((widget) => widget.key === key) + step);
    save();
    // Moving it in the page loses the keyboard's place
    nextTick(() => (button.disabled ? button.parentElement.querySelector('button:not(:disabled)') : button).focus());
}

function drag(event, key) {
    dragging.value = key;
    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', key);
    event.dataTransfer.setDragImage(event.currentTarget.closest('.widget'), 20, 20);
}

// Nothing moves until it is dropped, as browsers give up on dragging something that does
function drop() {
    if (dragging.value && target.value && target.value !== dragging.value) {
        place(dragging.value, layout.value.findIndex((widget) => widget.key === target.value));
        save();
    }

    dragging.value = null;
    target.value = null;
}

function reset() {
    resetting.value = false;
    router.delete(SAVED_AT, options);
}
</script>

<template>
    <header class="page-head">
        <div>
            <h1>{{ title }}</h1>
            <p v-if="description" v-html="description"></p>
        </div>
        <div v-if="editing" class="actions">
            <button type="button" class="button" @click="resetting = true">Start again</button>
            <button type="button" class="button" @click="choosing = true"><i class="fas fa-plus" aria-hidden="true"></i> Add widgets</button>
            <button type="button" class="button primary" @click="editing = false">Done</button>
        </div>
        <div v-else class="actions">
            <PanelLink v-for="shortcut in shortcuts" :key="shortcut.url" :href="shortcut.url" :vue="shortcut.vue" class="button"><i class="fas fa-plus" aria-hidden="true"></i> {{ shortcut.name }}</PanelLink>
            <button v-if="library" type="button" class="button" @click="editing = true"><i class="fas fa-sliders" aria-hidden="true"></i> Customise</button>
        </div>
    </header>

    <p v-for="notice in notices" :key="notice.text" class="notice warning"><PanelLink v-if="notice.url" :href="notice.url">{{ notice.text }}</PanelLink><template v-else>{{ notice.text }}</template></p>

    <div class="range-row">
        <div class="segments" role="group" aria-label="Period">
            <button v-for="one in ranges" :key="one.key" type="button" :aria-pressed="range === one.key" @click="show(one.key)">{{ one.name }}</button>
        </div>
        <p v-if="editing" class="quiet">Only your own dashboard changes, and it is saved as you go.</p>
    </div>

    <div v-if="!shown.length" class="card empty">
        <p>There is nothing on your dashboard.</p>
        <button type="button" class="button primary" @click="editing = true; choosing = true">Add widgets</button>
    </div>

    <div class="widgets" :class="{ loading, editing }" :aria-busy="loading">
        <div
            v-for="(widget, index) in shown" :key="widget.key" class="widget" :class="{ dragged: dragging === widget.key, target: dragging && target === widget.key && target !== dragging }" :style="{ '--columns': widths[widget.width] }" :data-type="widget.type"
            @dragover.prevent="target = widget.key" @drop.prevent="drop"
        >
            <div v-if="editing" class="widget-tools" role="group" :aria-label="`Change ${widget.name}`">
                <span class="widget-handle" draggable="true" title="Drag to move" aria-hidden="true" @dragstart="drag($event, widget.key)" @dragend="dragging = target = null"><i class="fas fa-grip-vertical"></i></span>
                <button type="button" class="icon-button" :disabled="index === 0" :aria-label="`Move ${widget.name} earlier`" title="Earlier" @click="move(widget.key, -1, $event)"><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
                <button type="button" class="icon-button" :disabled="index === shown.length - 1" :aria-label="`Move ${widget.name} later`" title="Later" @click="move(widget.key, 1, $event)"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                <select :value="widget.width" :aria-label="`Width of ${widget.name}`" @change="resize(widget.key, $event.target.value)">
                    <option v-for="(columns, width) in widths" :key="width" :value="width">{{ WIDTH_NAMES[width] }}</option>
                </select>
                <button type="button" class="icon-button" :aria-label="`Remove ${widget.name}`" title="Remove" @click="remove(widget.key)"><i class="fas fa-xmark" aria-hidden="true"></i></button>
            </div>
            <Widget :widget="widget" />
        </div>
    </div>

    <p v-if="notes" class="notes">{{ notes }}</p>

    <WidgetLibrary v-if="choosing" :library="library" :chosen="layout.map((widget) => widget.key)" @add="add" @remove="remove" @close="choosing = false" />

    <ConfirmDialog v-if="resetting" title="Start again?" action="Start again" @confirm="reset" @close="resetting = false">
        Your dashboard will go back to the widgets it began with.
    </ConfirmDialog>
</template>
