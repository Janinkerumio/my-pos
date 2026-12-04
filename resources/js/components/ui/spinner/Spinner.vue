<script setup>
import { LoaderCircle } from '@lucide/vue';
defineProps({ class: { type: String, default: 'size-4' } });
</script>

<template>
    <LoaderCircle :class="['animate-spin', $props.class]" aria-hidden="true" />
</template>
