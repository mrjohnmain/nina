<script setup>
import { computed, ref } from 'vue';
import { amount, ceiling, tick } from '../format.js';
import ChartCard from './ChartCard.vue';
import { useWidth } from './useWidth.js';

const HEIGHT = 220;
const MARGIN = { top: 10, right: 10, bottom: 26, left: 48 };
const LABEL_SPACE = 84;

const props = defineProps({ name: { type: String, required: true }, prefix: { type: String, default: '' }, points: { type: Array, required: true } });

const { element, width } = useWidth();
const active = ref(null);

const inner = computed(() => Math.max(0, width.value - MARGIN.left - MARGIN.right));
const top = computed(() => ceiling(Math.max(...props.points.flatMap((point) => [point.now, point.before]))));
const bottom = HEIGHT - MARGIN.bottom;
const x = (index) => MARGIN.left + (props.points.length > 1 ? (index * inner.value) / (props.points.length - 1) : inner.value / 2);
const y = (value) => bottom - (Math.max(0, value) / top.value) * (bottom - MARGIN.top);
const line = (key) => props.points.map((point, index) => `${index ? 'L' : 'M'}${x(index).toFixed(1)},${y(point[key]).toFixed(1)}`).join('');
const area = computed(() => `${line('now')}L${x(props.points.length - 1)},${bottom}L${x(0)},${bottom}Z`);

// Counted back from the latest, which is always labelled
const labelled = computed(() => {
    const every = Math.max(1, Math.ceil(props.points.length / Math.max(1, Math.floor(inner.value / LABEL_SPACE))));

    return props.points.map((point, index) => ({ ...point, index })).filter((point) => (props.points.length - 1 - point.index) % every === 0);
});

const anchor = (index) => (index === props.points.length - 1 ? 'end' : x(index) < MARGIN.left + LABEL_SPACE / 2 ? 'start' : 'middle');
const point = computed(() => props.points[active.value]);
const quiet = computed(() => props.points.every((one) => !one.now && !one.before));
const rows = computed(() => props.points.map((one) => [one.label, amount(one.now, props.prefix), amount(one.before, props.prefix)]));

function find(event) {
    const left = event.clientX - element.value.getBoundingClientRect().left - MARGIN.left;
    const index = Math.round((left / inner.value) * (props.points.length - 1));

    active.value = Math.max(0, Math.min(props.points.length - 1, index));
}

function step(event) {
    const by = { ArrowRight: 1, ArrowLeft: -1 }[event.key];

    if (!by) return;

    event.preventDefault();
    active.value = Math.max(0, Math.min(props.points.length - 1, (active.value ?? props.points.length - 1) + by));
}
</script>

<template>
    <ChartCard :name="name" :headings="['When', 'This period', 'Period before']" :rows="rows">
        <p v-if="quiet" class="quiet chart-quiet">None in this period, or the one before.</p>
        <template v-else>
            <div class="legend" aria-hidden="true"><span class="key-now">This period</span><span class="key-before">Period before</span></div>
            <div
                ref="element" class="plot" tabindex="0" role="img" :aria-label="`${name} over time. Use the arrow keys to read each value, or show it as a table.`"
                @pointermove="find" @pointerdown="find" @pointerleave="active = null" @focus="active ??= points.length - 1" @blur="active = null" @keydown="step"
            >
                <svg v-if="width" :width="width" :height="HEIGHT" aria-hidden="true">
                    <g v-for="value in [0, top / 2, top]" :key="value">
                        <line :x1="MARGIN.left" :x2="width - MARGIN.right" :y1="y(value)" :y2="y(value)" :class="value ? 'grid' : 'axis'" />
                        <text :x="MARGIN.left - 8" :y="y(value)" dy="0.32em" text-anchor="end">{{ tick(value, prefix) }}</text>
                    </g>
                    <text v-for="one in labelled" :key="one.index" :x="x(one.index)" :y="HEIGHT - 6" :text-anchor="anchor(one.index)">{{ one.label.replace('Week of ', '') }}</text>
                    <path :d="area" class="wash" />
                    <path :d="line('before')" class="line before" />
                    <path :d="line('now')" class="line now" />
                    <g v-if="point">
                        <line :x1="x(active)" :x2="x(active)" :y1="MARGIN.top" :y2="bottom" class="crosshair" />
                        <circle :cx="x(active)" :cy="y(point.before)" r="4" class="dot before" />
                        <circle :cx="x(active)" :cy="y(point.now)" r="4.5" class="dot now" />
                    </g>
                </svg>
                <div v-if="point" class="tip" role="status" :class="{ flipped: x(active) > width / 2 }" :style="{ left: `${x(active)}px` }">
                    <span>{{ point.label }}</span>
                    <p class="key-now"><strong>{{ amount(point.now, prefix) }}</strong> This period</p>
                    <p class="key-before"><strong>{{ amount(point.before, prefix) }}</strong> Period before</p>
                </div>
            </div>
        </template>
    </ChartCard>
</template>
