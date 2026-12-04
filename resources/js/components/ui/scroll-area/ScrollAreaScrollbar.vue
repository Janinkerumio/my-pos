<script setup>
import { ScrollAreaScrollbar } from 'reka-ui';
defineProps({ orientation: { type: String, default: 'vertical' } });
</script>

<template>
    <ScrollAreaScrollbar :orientation="orientation" class="flex touch-none select-none p-0.5 transition-colors" :class="orientation === 'vertical' ? 'h-full w-2.5 border-l border-l-transparent' : 'h-2.5 flex-col border-t border-t-transparent'">
        <slot />
    </ScrollAreaScrollbar>
</template>
