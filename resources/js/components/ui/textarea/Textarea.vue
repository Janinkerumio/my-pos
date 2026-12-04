<script setup>
import { cn } from '@/lib/utils';

defineOptions({ inheritAttrs: false });
const props = defineProps({ class: { type: String, default: '' }, rows: { type: [Number, String], default: 3 }, modelValue: { type: [String, Number], default: undefined }, defaultValue: { type: String, default: '' } });
const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <textarea
        v-bind="$attrs"
        :rows="rows"
        :value="props.modelValue ?? props.defaultValue ?? $attrs.value"
        :class="cn('flex min-h-24 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50', props.class)"
        @input="emit('update:modelValue', $event.target.value)"
    />
</template>
