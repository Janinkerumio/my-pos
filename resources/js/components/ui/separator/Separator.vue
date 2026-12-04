<script setup>
defineProps({ orientation: { type: String, default: 'horizontal' } });
</script>

<template>
    <div role="separator" :aria-orientation="orientation" :class="orientation === 'vertical' ? 'h-full w-px bg-border' : 'h-px w-full bg-border'" />
</template>
