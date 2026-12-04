<script setup>
import { CheckboxIndicator, CheckboxRoot } from 'reka-ui';

defineOptions({ inheritAttrs: false });

const props = defineProps({
    modelValue: { type: Boolean, default: undefined },
    checked: { type: Boolean, default: undefined },
});
const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <CheckboxRoot
        v-bind="$attrs"
        :checked="props.modelValue ?? props.checked"
        :default-checked="props.modelValue === undefined && props.checked === undefined ? false : undefined"
        class="peer grid size-4 shrink-0 place-items-center rounded-[4px] border border-input bg-background text-primary shadow-xs outline-none transition focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 data-[state=checked]:border-primary data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground"
        @update:checked="emit('update:modelValue', $event)"
    >
        <CheckboxIndicator class="grid place-items-center">
            <svg viewBox="0 0 16 16" fill="none" class="size-3.5" aria-hidden="true">
                <path d="m3.5 8 3 3 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </CheckboxIndicator>
    </CheckboxRoot>
</template>
