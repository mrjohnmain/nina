<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { watch } from 'vue';
import Shell from './Shell.vue';
import { dismiss, toast, toasts } from './toast.js';

const page = usePage();
const year = new Date().getFullYear();

const told = new Set();

watch(() => page.props.notice, (notice) => {
    if (!notice || told.has(notice.id)) return;

    told.add(notice.id);
    toast(notice.text, notice.bad);
}, { immediate: true });
</script>

<template>
    <Head :title="page.props.title" />
    <Shell :shell="page.props.shell" />
    <main id="admin-content" class="panel-main" tabindex="-1">
        <slot />
    </main>
    <!-- The same as admin/common/footer.blade.php -->
    <footer class="panel-footer">NINA: InterNet Architecture &copy; {{ year }} <a href="https://www.firsthouseontheleft.com" target="_blank" rel="noopener">First House on the Left</a></footer>
    <div class="toasts" role="status">
        <div v-for="one in toasts" :key="one.id" class="toast-note" :class="{ bad: one.bad }">
            <i :class="`fas fa-${one.bad ? 'circle-exclamation' : 'circle-check'}`" aria-hidden="true"></i>
            <span>{{ one.text }}</span>
            <button type="button" aria-label="Dismiss" @click="dismiss(one.id)"><i class="fas fa-xmark" aria-hidden="true"></i></button>
        </div>
    </div>
</template>
