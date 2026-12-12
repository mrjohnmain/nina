<script setup>
import { computed } from 'vue';
import PanelLink from '../PanelLink.vue';

const props = defineProps({ name: { type: String, required: true }, headings: { type: Array, required: true }, rows: { type: Array, required: true }, empty: { type: String, default: 'Nothing in this period.' }, more: { type: Array, default: null } });
const largest = computed(() => Math.max(1, ...props.rows.map((row) => row.value ?? 0)));
</script>

<template>
    <section class="card chart-card" :aria-label="name">
        <header><h2>{{ name }}</h2></header>
        <p v-if="!rows.length" class="quiet">{{ empty }}</p>
        <table v-else class="ranked-table" :class="{ counted: rows[0].value !== null }">
            <thead><tr><th v-for="heading in headings" :key="heading" scope="col">{{ heading }}</th></tr></thead>
            <tbody>
                <tr v-for="(row, index) in rows" :key="index">
                    <td>
                        <PanelLink v-if="row.url && row.vue" :href="row.url">{{ row.label }}</PanelLink>
                        <a v-else-if="row.url" :href="row.url" target="_blank" rel="noopener">{{ row.label }}</a>
                        <template v-else>{{ row.label }}</template>
                        <div v-if="row.value !== null" class="ranked-bar" :style="{ width: `${(100 * row.value) / largest}%` }"></div>
                    </td>
                    <td v-for="(cell, column) in row.cells" :key="column">{{ cell }}</td>
                </tr>
            </tbody>
        </table>
        <p v-if="more" class="chart-note"><PanelLink :href="more[1]">{{ more[0] }}</PanelLink></p>
    </section>
</template>
