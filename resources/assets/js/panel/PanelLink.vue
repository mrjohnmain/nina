<script setup>
import { Link } from '@inertiajs/vue3';
import { inject } from 'vue';

// Pages that are still Blade views have to be loaded in full, as does anything reached from one
defineProps({ href: { type: String, required: true }, vue: { type: Boolean, default: true } });

const insidePanel = inject('insidePanel', false);
</script>

<template>
    <Link v-if="vue && insidePanel" :href="href"><slot /></Link>
    <a v-else :href="href"><slot /></a>
</template>
