<script setup>
import { number } from '../format.js';
import PanelLink from '../PanelLink.vue';

defineProps({ name: { type: String, required: true }, items: { type: Array, required: true } });
</script>

<template>
    <section class="attention" :aria-label="name">
        <h2>{{ name }}</h2>
        <p v-if="!items.length" class="quiet"><i class="fas fa-circle-check" aria-hidden="true"></i> Nothing is waiting for you.</p>
        <ul v-else>
            <li v-for="one in items" :key="one.label">
                <component :is="one.url ? PanelLink : 'div'" v-bind="one.url ? { href: one.url, vue: one.vue } : {}" class="attention-item" :class="{ urgent: one.urgent }">
                    <i :class="`fas fa-${one.icon}`" aria-hidden="true"></i>
                    <span><strong>{{ number(one.count) }}</strong> {{ one.label }}</span>
                    <i v-if="one.url" class="fas fa-chevron-right" aria-hidden="true"></i>
                </component>
            </li>
        </ul>
    </section>
</template>
