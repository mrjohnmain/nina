<script setup>
import { router, useForm } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import ConfirmDialog from '../ConfirmDialog.vue';

const POLL_EVERY = 3000;

const props = defineProps({ title: String, status: Object, problem_reading: String, upgrade: Object, detached: Boolean, busy: Boolean, can_upgrade: Boolean, urls: Object });

const form = useForm({ tag: props.status?.tags?.some((tag) => tag.name === props.status.latest_tag) ? props.status.latest_tag : '' });
const asking = ref(false);
const step = ref(props.upgrade?.step ?? '');
let timer;
let left = false;

const notices = computed(() => {
    const { status, upgrade } = props;
    const all = [];
    const add = (tone, text) => all.push({ tone, text });

    if (upgrade?.status === 'succeeded') add('good', upgrade.message);
    if (upgrade?.status === 'failed') add('bad', `The last upgrade did not finish. ${upgrade.message}`);
    if (upgrade?.status === 'expired') add('warning', `The upgrade to ${upgrade.tag} was never picked up. Check that the scheduled job is running under the deployment account.`);
    if (upgrade?.status === 'interrupted') add('bad', `The upgrade to ${upgrade.tag} was interrupted. Run "php artisan nina:upgrade --recover" on the server to restore the previous version.`);
    if (props.problem_reading) add('bad', `The installed version of NINA could not be read. ${props.problem_reading}`);

    if (!status) return all;

    if (status.local_changes) add('warning', 'The installed NINA package has local changes, which are thrown away by an upgrade. The rest of the site is not changed.');
    else if (status.local_changes_error) add('warning', `NINA could not be checked for local changes. ${status.local_changes_error} It is checked again before an upgrade starts.`);

    if (status.remote_error) add('bad', `The available releases could not be found. ${status.remote_error} Check that Git is installed and that the web server's account can reach NINA's repository.`);
    else if (status.newer_available) add('info', `NINA ${status.latest_tag} is available${status.latest_tag_date_formatted ? `, from ${status.latest_tag_date_formatted}` : ''}.`);
    else if (!status.latest_tag) add('info', 'There are no releases that Composer can install, so an upgrade cannot be offered.');
    else if (status.newer_available === null && status.is_branch) add('info', `The latest release is ${status.latest_tag}, but it could not be compared with the branch that is installed.`);
    else add('good', 'NINA is up to date with the latest release.');

    if (props.detached) add('info', "Upgrades run as the web server's account, which needs to be able to write to vendor. It is safer to set NINA_UPGRADE_RUNNER=scheduled, and to run the job from the deployment account's crontab.");

    return all;
});

// The site is in maintenance mode for much of it, so not being answered is expected
async function poll() {
    try {
        const response = await fetch(props.urls.status, { headers: { Accept: 'application/json' } });
        const state = response.ok ? await response.json() : null;

        if (left) return;

        if (state?.status && !['queued', 'running'].includes(state.status)) {
            window.location.reload();
            return;
        }

        step.value = state?.step ?? step.value;
    } catch { /* As above */ }

    if (!left) timer = setTimeout(poll, POLL_EVERY);
}

const start = () => form.post(props.urls.release, { onFinish: () => { asking.value = false; } });

onMounted(() => props.busy && poll());
watch(() => props.busy, (busy) => busy && poll());
onBeforeUnmount(() => {
    left = true;
    clearTimeout(timer);
});
const refresh = () => router.reload();
</script>

<template>
    <header class="page-head"><h1>{{ title }}</h1><button type="button" class="button" @click="refresh"><i class="fas fa-rotate" aria-hidden="true"></i> Check again</button></header>

    <p v-if="busy" class="notice info" role="status"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> NINA is being upgraded. It can take several minutes, with the site showing a maintenance page until it finishes. You can leave this page. {{ step }}</p>
    <p v-for="notice in notices" :key="notice.text" class="notice" :class="notice.tone">{{ notice.text }}</p>

    <div v-if="status" class="form-columns single">
        <div class="form-main">
            <section class="card" aria-label="Installed version">
                <h2>Installed version</h2>
                <dl class="details">
                    <div><dt>Installed</dt><dd>{{ status.current_label }}</dd></div>
                    <div><dt>Last commit</dt><dd>{{ status.committed_at_formatted ?? 'Not known' }}{{ status.commit_short ? ` (${status.commit_short})` : '' }}</dd></div>
                    <div><dt>Latest release</dt><dd>{{ status.latest_tag ?? 'None' }}</dd></div>
                </dl>
            </section>

            <section class="card" aria-label="Upgrade NINA">
                <h2>Upgrade NINA</h2>
                <form @submit.prevent="asking = true">
                    <div class="field">
                        <label for="release" class="field-label">Release</label>
                        <select id="release" v-model="form.tag" :disabled="!can_upgrade" aria-describedby="release-help">
                            <option value="">Choose one</option>
                            <option v-for="tag in status.tags" :key="tag.name" :value="tag.name" :disabled="!tag.composer_compatible">{{ tag.name }}{{ tag.composer_compatible ? '' : ' (Composer cannot install it)' }}</option>
                        </select>
                        <p v-if="form.errors.tag" class="field-error">{{ form.errors.tag }}</p>
                        <p id="release-help" class="field-help">This changes which version of NINA the site asks Composer for, then updates the database and rebuilds the site's scripts and styles.</p>
                    </div>
                    <button type="submit" class="button primary" :disabled="!can_upgrade || !form.tag || form.processing">Upgrade</button>
                </form>
            </section>
        </div>
    </div>

    <ConfirmDialog v-if="asking" title="Upgrade NINA?" action="Upgrade" safe :busy="form.processing" @confirm="start" @close="asking = false">
        The site will show a maintenance page while NINA is updated, the database is changed and its scripts and styles are rebuilt.
    </ConfirmDialog>
</template>
