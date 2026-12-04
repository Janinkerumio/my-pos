<script setup>
defineProps({ src: { type: String, required: true }, alt: { type: String, default: '' } });
</script>

<template><img :src="src" :alt="alt" class="aspect-square size-full object-cover" /></template>
