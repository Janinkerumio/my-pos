<script setup>
import { computed } from 'vue';

const props = defineProps({ cents: { type: Number, default: 0 } });
const formatted = computed(() => new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
}).format((props.cents ?? 0) / 100));
</script>

<template><span class="tabular-nums">{{ formatted }}</span></template>
