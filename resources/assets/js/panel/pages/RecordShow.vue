<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import ActionButton from '../ActionButton.vue';
import FormBlock from '../FormBlock.vue';
import PageTabs from '../PageTabs.vue';
import { dateTime } from '../format.js';

const props = defineProps({ title: String, description: String, back: Array, badge: Array, actions: Array, delete: String, tabs: Array, blocks: Array });

const columns = computed(() => [props.blocks.filter((block) => !block.aside), props.blocks.filter((block) => block.aside)].filter((blocks) => blocks.length));
const removal = computed(() => ({ name: 'Delete', icon: 'trash', url: props.delete, method: 'delete', style: 'quiet-danger', confirm: 'It will no longer be in the admin area.' }));
</script>

<template>
    <header class="page-head">
        <div>
            <Link v-if="back" :href="back[1]" class="back"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ back[0] }}</Link>
            <h1>{{ title }} <span v-if="badge" class="badge-note" :class="badge[1]">{{ badge[0] }}</span></h1>
            <p v-if="description" v-html="description"></p>
        </div>
        <div class="actions">
            <ActionButton v-if="props.delete" :action="removal" />
            <ActionButton v-for="action in actions" :key="action.url" :action="action" />
        </div>
    </header>

    <PageTabs :tabs="tabs" />

    <div class="form-columns" :class="{ single: columns.length < 2 }">
        <div v-for="(blocks, side) in columns" :key="side" :class="side ? 'form-aside' : 'form-main'">
            <template v-for="(block, index) in blocks" :key="index">
                <p v-if="block.type === 'notice'" class="notice" :class="block.tone">{{ block.text }}</p>

                <p v-else-if="block.type === 'download'" class="notice good" role="status">{{ block.text }} <a :href="block.url" class="button">{{ block.name }}</a></p>

                <section v-else class="card" :aria-label="block.title">
                    <h2>{{ block.title }}</h2>

                    <dl v-if="block.type === 'details'" class="details">
                        <div v-for="row in block.rows" :key="row.name">
                            <dt>{{ row.name }}</dt>
                            <dd><a v-if="row.url" :href="row.url">{{ row.value }}</a><template v-else>{{ row.date ? dateTime(row.value) : row.value || 'Nothing' }}</template></dd>
                        </div>
                    </dl>

                    <div v-else-if="block.type === 'table'" class="chart-table whole">
                        <table>
                            <thead><tr><th v-for="heading in block.headings" :key="heading" scope="col">{{ heading }}</th></tr></thead>
                            <tbody><tr v-for="(row, number) in block.rows" :key="number"><td v-for="(cell, column) in row" :key="column">{{ cell }}</td></tr></tbody>
                            <tfoot><tr v-for="[name, value] in block.totals" :key="name"><th scope="row" :colspan="block.headings.length - 1">{{ name }}</th><td>{{ value }}</td></tr></tfoot>
                        </table>
                    </div>

                    <ol v-else-if="block.type === 'thread'" class="thread">
                        <li v-for="(entry, number) in block.entries" :key="number">
                            <p class="thread-head"><strong>{{ entry.who }}</strong> <time :datetime="entry.when">{{ dateTime(entry.when) }}</time>
                                <ActionButton v-if="entry.delete" :action="{ name: 'Delete this reply', icon: 'trash', url: entry.delete, method: 'delete', confirm: 'It will no longer be in the conversation.' }" :about="entry.who" icon-only />
                            </p>
                            <!-- Escaped by the server, which only adds line breaks and links -->
                            <div v-html="entry.html"></div>
                            <a v-if="entry.file" :href="entry.file[1]"><i class="fas fa-paperclip" aria-hidden="true"></i> {{ entry.file[0] }}</a>
                        </li>
                    </ol>

                    <FormBlock v-else-if="block.type === 'form'" :block="block" />

                    <FormBlock v-if="block.form" :key="JSON.stringify(block.rows)" :block="block.form" />
                </section>
            </template>
        </div>
    </div>
</template>
