<script setup>
import { computed } from 'vue';
import { followNames } from './useFields.js';

/** One row, which has its own images, and a reference of its own to make */
const props = defineProps({ field: { type: Object, required: true }, item: { type: Object, required: true } });

const fields = computed(() => props.field.fields.map((field) => ({ ...field, existing: props.item.existing[field.path[0]] ?? field.existing })));

if (String(props.item.id).startsWith('new-')) followNames(props.field.fields, () => props.item.values);
</script>

<template>
    <div class="repeater-body"><slot :fields="fields" /></div>
</template>
