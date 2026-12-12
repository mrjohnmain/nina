import { computed, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { slug } from '../format.js';

const NEW = 'new-';
let next = 1;

export const keyOf = (field) => field.path.join('.');

/** What a field starts with, where that is not simply its value */
export function starting(field) {
    if (['images', 'files'].includes(field.type)) return { added: [], removed: [] };

    if (field.type === 'repeater') {
        return {
            removed: [],
            items: field.items.map((item) => ({ id: item.id, existing: item.existing ?? {}, was: Object.fromEntries((field.was ?? []).map((name) => [name, item.values[name]])), values: Object.fromEntries(field.fields.map((one) => [keyOf(one), startingIn(one, item)])) })),
        };
    }

    return field.value ?? (['choices', 'tags'].includes(field.type) ? [] : '');
}

const startingIn = (field, item) => (['images', 'files'].includes(field.type) ? starting(field) : item.values[keyOf(field)] ?? '');

export const blankItem = (field) => ({ id: `${NEW}${Date.now()}-${next++}`, existing: {}, was: {}, values: Object.fromEntries(field.fields.map((one) => [keyOf(one), starting(one)])) });

/** Make the reference of anything new follow its name until someone changes it */
export function followNames(fields, values) {
    fields.filter((field) => field.slugOf).forEach((field) => {
        let last = '';

        watch(() => values()[field.slugOf], (value) => {
            if (values()[keyOf(field)] === last) {
                last = slug(value);
                values()[keyOf(field)] = last;
            }
        });
    });
}

/**
 * A form made of the fields that a controller has described, which sends them under the names and in the shapes that
 * NINA's requests and models expect
 * @param {() => Array} fields What it has
 * @param {() => Object} hidden What else it sends
 */
export function useFields(fields, hidden) {
    const initial = () => Object.fromEntries(fields().map((field) => [keyOf(field), starting(field)]));
    // Kept flat, as a field's name could be the start of another's, and nested when it is sent
    const form = useForm({ values: initial() });
    const uploads = ref(0);
    const busy = computed(() => form.processing || uploads.value > 0);

    const visible = (field) => !field.when || field.when.in.some((value) => String(value) === String(form.values[field.when.field]));

    function addUploads(data, field, value, identifier) {
        const name = field.path[0];
        (data[name] ??= {})[identifier] = value.added;
        (data[`${name}-delete`] ??= {})[identifier] = value.removed;
    }

    function addItems(data, field, value) {
        data[`${field.name}_id`] = value.items.map((item) => item.id);
        data[`${field.name}_delete`] = value.removed;

        value.items.forEach((item) => {
            field.fields.forEach((one) => {
                if (['images', 'files'].includes(one.type)) addUploads(data, one, item.values[keyOf(one)], item.id);
                else (data[one.path[0]] ??= {})[item.id] = item.values[keyOf(one)];
            });

            // What stock was when the form was opened, as some could have been sold since
            Object.entries(item.was).forEach(([name, value]) => { (data[`${name}_was`] ??= {})[item.id] = value; });
        });
    }

    function nested() {
        const data = { ...hidden() };

        fields().forEach((field) => {
            const value = form.values[keyOf(field)];

            if (['images', 'files'].includes(field.type)) {
                addUploads(data, field, value, hidden().identifier);
            } else if (field.type === 'repeater') {
                addItems(data, field, value);
            } else {
                let target = data;
                field.path.slice(0, -1).forEach((name) => { target = target[name] ??= {}; });
                // An empty list would be taken to mean that the form did not have the field
                target[field.path.at(-1)] = Array.isArray(value) && !value.length ? [''] : value;
            }
        });

        return data;
    }

    /** Start again from what was saved, keeping any field that was changed again in the meantime */
    function restart(sent) {
        const before = JSON.parse(sent);
        const now = { ...form.values };

        form.defaults({ values: initial() });
        form.reset();

        fields().forEach((field) => {
            const key = keyOf(field);

            // Rows and uploads that were new now have IDs, and would be saved again under their old ones
            if (!['repeater', 'images', 'files'].includes(field.type) && JSON.stringify(now[key]) !== JSON.stringify(before[key])) form.values[key] = now[key];
        });
    }

    return { form, uploads, busy, visible, nested, restart };
}
