<script setup>
import Field from './Field.vue';
import { keyOf } from './useFields.js';

/** Fields in a row or two across, whose values are kept together in the model */
defineProps({
    fields: { type: Array, required: true }, errors: { type: Object, required: true }, identifier: { type: [String, Number], default: null },
    title: { type: String, default: null }, errorKey: { type: Function, default: null },
});

const emit = defineEmits(['uploading']);
const values = defineModel({ type: Object, required: true });
</script>

<template>
    <div class="fields">
        <Field
            v-for="field in fields" :key="keyOf(field)" v-model="values[keyOf(field)]" :class="{ half: field.half }" :field="field" :identifier="identifier === null ? null : String(identifier)"
            :errors="errors" :error="errors[errorKey ? errorKey(field) : keyOf(field)]" :titled="field.label === title" @uploading="emit('uploading', $event)"
        />
    </div>
</template>
