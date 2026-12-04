<script setup>
import { TabsRoot } from 'reka-ui';

defineOptions({ inheritAttrs: false });
const props = defineProps({ modelValue: { type: [String, Number], default: undefined }, defaultValue: { type: [String, Number], default: undefined }, orientation: { type: String, default: 'horizontal' }, dir: { type: String, default: 'ltr' } });
const emit = defineEmits(['update:modelValue']);
</script>

<template><TabsRoot v-bind="$attrs" :model-value="props.modelValue" :default-value="props.defaultValue" :orientation="orientation" :dir="dir" @update:model-value="emit('update:modelValue', $event)"><slot /></TabsRoot></template>
