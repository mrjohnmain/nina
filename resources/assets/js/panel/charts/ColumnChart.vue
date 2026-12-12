<script setup>
import { computed, ref } from 'vue';
import { ceiling, tick } from '../format.js';
import ChartCard from './ChartCard.vue';
import { useWidth } from './useWidth.js';

const HEIGHT = 220;
const MARGIN = { top: 10, right: 4, bottom: 26, left: 48 };
const WIDEST = 24;
const CORNER = 4;
const LABEL_SPACE = 84;

/** For a site's own charts, whose marks are in nina.json's documentation */
const props = defineProps({ name: { type: String, required: true }, prefix: { type: String, default: '' }, marks: { type: Array, required: true } });

const { element, width } = useWidth();
const active = ref(null);

const band = computed(() => Math.max(0, width.value - MARGIN.left - MARGIN.right) / Math.max(1, props.marks.length));
const thick = computed(() => Math.min(WIDEST, Math.max(1, band.value - 2)));
const top = computed(() => ceiling(Math.max(0, ...props.marks.map((mark) => mark.value))));
const bottom = HEIGHT - MARGIN.bottom;
const middle = (index) => MARGIN.left + band.value * (index + 0.5);
const y = (value) => bottom - (Math.max(0, value) / top.value) * (bottom - MARGIN.top);
const every = computed(() => Math.max(1, Math.ceil(LABEL_SPACE / Math.max(1, band.value))));

function column(mark, index) {
    const tall = bottom - y(mark.value);
    const corner = Math.min(CORNER, tall, thick.value / 2);
    const left = middle(index) - thick.value / 2;

    return `M${left},${bottom}v${corner - tall}q0,${-corner} ${corner},${-corner}h${thick.value - 2 * corner}q${corner},0 ${corner},${corner}v${tall - corner}z`;
}

function step(event) {
    const by = { ArrowRight: 1, ArrowLeft: -1 }[event.key];

    if (!by) return;

    event.preventDefault();
    active.value = Math.max(0, Math.min(props.marks.length - 1, (active.value ?? -1) + by));
}
</script>

<template>
    <ChartCard :name="name" :headings="['', name]" :rows="marks.map((mark) => [mark.label, mark.shown])">
        <div ref="element" class="plot" tabindex="0" role="img" :aria-label="`${name}. Use the arrow keys to read each value, or show it as a table.`" @pointerleave="active = null" @focus="active ??= 0" @blur="active = null" @keydown="step">
            <svg v-if="width" :width="width" :height="HEIGHT" aria-hidden="true">
                <g v-for="value in [0, top / 2, top]" :key="value">
                    <line :x1="MARGIN.left" :x2="width - MARGIN.right" :y1="y(value)" :y2="y(value)" :class="value ? 'grid' : 'axis'" />
                    <text :x="MARGIN.left - 8" :y="y(value)" dy="0.32em" text-anchor="end">{{ tick(value, prefix) }}</text>
                </g>
                <g v-for="(mark, index) in marks" :key="index" @pointerenter="active = index" @pointerdown="active = index">
                    <rect :x="middle(index) - band / 2" :y="MARGIN.top" :width="band" :height="bottom - MARGIN.top" fill="transparent" />
                    <path v-if="mark.value > 0" :d="column(mark, index)" class="bar" :class="{ lifted: active === index }" />
                    <text v-if="index % every === 0" :x="middle(index)" :y="HEIGHT - 6" text-anchor="middle">{{ mark.label }}</text>
                </g>
            </svg>
            <div v-if="marks[active]" class="tip" role="status" :class="{ flipped: middle(active) > width / 2 }" :style="{ left: `${middle(active)}px` }">
                <span>{{ marks[active].label }}</span>
                <p><strong>{{ marks[active].shown }}</strong> {{ marks[active].note }}</p>
            </div>
        </div>
    </ChartCard>
</template>
