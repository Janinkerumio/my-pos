<script setup>
import { SwitchRoot, SwitchThumb } from 'reka-ui';

defineOptions({ inheritAttrs: false });
const props = defineProps({ modelValue: { type: Boolean, default: undefined }, checked: { type: Boolean, default: undefined }, disabled: { type: Boolean, default: false } });
const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <SwitchRoot
        v-bind="$attrs"
        :checked="props.modelValue ?? props.checked"
        :default-checked="props.modelValue === undefined && props.checked === undefined ? false : undefined"
        :disabled="disabled"
        class="peer inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full border border-transparent bg-input transition-colors data-[state=checked]:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        @update:checked="emit('update:modelValue', $event)"
    >
        <SwitchThumb class="pointer-events-none block size-5 rounded-full bg-background shadow-sm ring-0 transition-transform data-[state=checked]:translate-x-5 data-[state=unchecked]:translate-x-0" />
    </SwitchRoot>
</template>
