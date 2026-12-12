<script setup>
import { computed } from 'vue';
import PanelLink from '../PanelLink.vue';
import ChartCard from './ChartCard.vue';

const props = defineProps({ name: { type: String, required: true }, rows: { type: Array, required: true }, note: { type: String, default: null }, empty: { type: String, default: undefined } });
const largest = computed(() => Math.max(1, ...props.rows.map((row) => row.value)));
</script>

<template>
    <ChartCard :name="name" :headings="['', 'Total']" :rows="rows.map((row) => [row.label, row.shown])" :empty="empty">
        <p v-if="note" class="quiet chart-note">{{ note }}</p>
        <ol class="ranked">
            <li v-for="(row, index) in rows" :key="index">
                <div>
                    <span class="ranked-name"><PanelLink v-if="row.url" :href="row.url" :vue="row.vue ?? true">{{ row.label }}</PanelLink><template v-else>{{ row.label }}</template><small v-if="row.detail">{{ row.detail }}</small></span>
                    <span class="ranked-value">{{ row.shown }}</span>
                </div>
                <div class="ranked-bar" :style="{ width: `${(100 * Math.max(0, row.value)) / largest}%` }"></div>
            </li>
        </ol>
    </ChartCard>
</template>
