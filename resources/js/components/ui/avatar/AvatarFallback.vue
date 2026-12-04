<script setup>
defineProps({ class: { type: String, default: '' } });
</script>

<template>
    <span :class="['flex size-full items-center justify-center rounded-full bg-muted text-xs font-medium', $props.class]"><slot /></span>
</template>
