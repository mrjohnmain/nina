<script setup>
import { computed, defineAsyncComponent, useId } from 'vue';
import ChoicesField from './ChoicesField.vue';
import ImagesField from './ImagesField.vue';
import MediaField from './MediaField.vue';
import RepeaterField from './RepeaterField.vue';
import TagsField from './TagsField.vue';

// The editor is the admin area's largest library, and many forms have none
const RichTextField = defineAsyncComponent(() => import('./RichTextField.vue'));

const COMPONENTS = { richtext: RichTextField, choices: ChoicesField, images: ImagesField, files: ImagesField, media: MediaField, repeater: RepeaterField, tags: TagsField };

const props = defineProps({ errors: { type: Object, default: () => ({}) }, field: { type: Object, required: true }, error: { type: String, default: null }, titled: Boolean, identifier: { type: String, default: null } });
const emit = defineEmits(['uploading']);
const value = defineModel({ required: true, type: null });

const id = useId();
const component = computed(() => COMPONENTS[props.field.type]);
// Only what each takes, as anything else would end up as an attribute
const extra = computed(() => ({ images: { identifier: props.identifier }, files: { identifier: props.identifier }, repeater: { errors: props.errors } })[props.field.type] ?? {});
const described = computed(() => [props.error && `${id}-error`, props.field.help && `${id}-help`].filter(Boolean).join(' ') || null);
const common = computed(() => ({ id, 'aria-describedby': described.value, 'aria-invalid': props.error ? 'true' : null, 'aria-required': props.field.required ? 'true' : null }));
</script>

<template>
    <div class="field" :class="[`field-${field.type}`, { wrong: error }]">
        <label v-if="field.type === 'switch'" class="switch">
            <input v-model="value" type="checkbox" role="switch" v-bind="common">
            <span>{{ field.label }}</span>
        </label>

        <template v-else>
            <component :is="component ? 'div' : 'label'" :id="component ? `${id}-label` : null" class="field-label" :class="{ 'shell-hidden': titled }" :for="component ? null : id">
                {{ field.label }}<span v-if="!field.required && ['text', 'textarea', 'email', 'url'].includes(field.type)" class="optional">Optional</span>
            </component>

            <component :is="component" v-if="component" v-model="value" :field="field" :labelled-by="`${id}-label`" v-bind="extra" @uploading="emit('uploading', $event)" />
            <select v-else-if="field.type === 'select'" v-model="value" v-bind="common">
                <option v-if="!field.required" value="">{{ field.placeholder ?? 'None' }}</option>
                <option v-for="option in field.options" :key="option.value" :value="option.value">{{ option.label }}</option>
            </select>
            <textarea v-else-if="field.type === 'textarea'" v-model="value" :rows="field.rows ?? 3" v-bind="common"></textarea>
            <input v-else-if="field.type === 'file'" type="file" v-bind="common" @change="value = $event.target.files[0] ?? null">
            <input v-else v-model="value" :type="field.type" :min="field.min" :max="field.max" :step="field.type === 'number' ? field.step ?? 'any' : null" :autocomplete="field.type === 'password' ? 'new-password' : 'off'" v-bind="common">
        </template>

        <p v-if="error" :id="`${id}-error`" class="field-error">{{ error }}</p>
        <p v-if="field.help" :id="`${id}-help`" class="field-help">{{ field.help }}</p>
    </div>
</template>
