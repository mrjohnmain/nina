<script setup>
import { computed, onMounted, ref } from 'vue';

const props = defineProps({ library: { type: Array, required: true }, chosen: { type: Array, required: true } });
const emit = defineEmits(['add', 'remove', 'close']);

const ICONS = { attention: 'bell', figure: 'hashtag', trend: 'chart-line', bars: 'chart-bar', columns: 'chart-column', table: 'table-list' };

const dialog = ref(null);
const term = ref('');

const groups = computed(() => {
    const wanted = term.value.trim().toLowerCase();

    return Object.entries(Object.groupBy(props.library.filter((widget) => `${widget.group} ${widget.name} ${widget.description}`.toLowerCase().includes(wanted)), (widget) => widget.group));
});

onMounted(() => dialog.value.showModal());
</script>

<template>
    <dialog ref="dialog" class="library-panel" aria-label="Add widgets" @close="emit('close')" @click="$event.target === dialog && dialog.close()">
        <div class="library-body">
            <header>
                <h2>Add widgets</h2>
                <button type="button" class="icon-button" aria-label="Close" @click="dialog.close()"><i class="fas fa-xmark" aria-hidden="true"></i></button>
                <input v-model="term" type="search" placeholder="Find a widget" aria-label="Find a widget">
            </header>
            <p v-if="!groups.length" class="quiet">Nothing matches.</p>
            <section v-for="[group, widgets] in groups" :key="group" :aria-label="group">
                <h3>{{ group }}</h3>
                <ul>
                    <li v-for="widget in widgets" :key="widget.key">
                        <i :class="`fas fa-${ICONS[widget.type]}`" aria-hidden="true"></i>
                        <div><strong>{{ widget.name }}</strong><p>{{ widget.description }}</p></div>
                        <button v-if="chosen.includes(widget.key)" type="button" class="button" :aria-label="`Remove ${widget.name}`" @click="emit('remove', widget.key)">Remove</button>
                        <button v-else type="button" class="button primary" :aria-label="`Add ${widget.name}`" @click="emit('add', widget)">Add</button>
                    </li>
                </ul>
            </section>
        </div>
    </dialog>
</template>
