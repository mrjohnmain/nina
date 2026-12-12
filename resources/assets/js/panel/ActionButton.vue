<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import ConfirmDialog from './ConfirmDialog.vue';

const props = defineProps({ action: { type: Object, required: true }, iconOnly: Boolean, about: { type: String, default: '' } });
const asking = ref(false);
const busy = ref(false);

function run() {
    router.visit(props.action.url, {
        method: props.action.method,
        preserveScroll: true,
        onStart: () => { busy.value = true; },
        onFinish: () => {
            busy.value = false;
            asking.value = false;
        },
    });
}
</script>

<template>
    <button
        type="button" :class="[iconOnly ? 'icon-button' : 'button', action.style]" :disabled="busy" :title="iconOnly ? action.name : null"
        :aria-label="iconOnly ? `${action.name}: ${about}` : null" @click="action.confirm ? asking = true : run()"
    >
        <i :class="`fas fa-${action.icon}`" aria-hidden="true"></i><template v-if="!iconOnly"> {{ action.name }}</template>
    </button>
    <ConfirmDialog v-if="asking" :title="action.name" :action="action.name" :safe="action.style !== 'danger' && action.method !== 'delete'" :busy="busy" @confirm="run" @close="asking = false">{{ action.confirm }}</ConfirmDialog>
</template>
