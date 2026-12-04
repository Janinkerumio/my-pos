<script setup>
import { cn } from '@/lib/utils';

defineOptions({ inheritAttrs: false });

defineProps({
    type: { type: String, default: 'text' },
    class: { type: String, default: '' },
});
</script>

<template>
    <input
        v-bind="$attrs"
        :type="type"
        :class="cn('flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm outline-none transition placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50', $props.class)"
    />
</template>
