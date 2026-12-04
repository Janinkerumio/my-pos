<script setup>
import { ToggleGroupRoot } from 'reka-ui';
import { cn } from '@/lib/utils';

defineOptions({ inheritAttrs: false });
const props = defineProps({ modelValue: { type: [String, Array], default: undefined }, defaultValue: { type: [String, Array], default: undefined }, type: { type: String, default: 'single' }, disabled: { type: Boolean, default: false }, rovingFocus: { type: Boolean, default: true }, class: { type: String, default: '' } });
const emit = defineEmits(['update:modelValue']);
</script>

<template><ToggleGroupRoot v-bind="$attrs" :model-value="props.modelValue" :default-value="props.defaultValue" :type="type" :disabled="disabled" :roving-focus="rovingFocus" :class="cn('flex items-center gap-1', props.class)" @update:model-value="emit('update:modelValue', $event)"><slot /></ToggleGroupRoot></template>
