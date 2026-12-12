<script setup>
import { onMounted, ref } from 'vue';

defineProps({ title: { type: String, required: true }, action: { type: String, required: true }, busy: Boolean, safe: Boolean });
const emit = defineEmits(['confirm', 'close']);
const dialog = ref(null);

onMounted(() => dialog.value.showModal());
</script>

<template>
    <dialog ref="dialog" class="confirm" :aria-label="title" @close="emit('close')">
        <h2>{{ title }}</h2>
        <p><slot /></p>
        <div class="actions">
            <button type="button" class="button" autofocus @click="dialog.close()">Cancel</button>
            <button type="button" class="button" :class="safe ? 'primary' : 'danger'" :disabled="busy" @click="emit('confirm')">{{ action }}</button>
        </div>
    </dialog>
</template>
