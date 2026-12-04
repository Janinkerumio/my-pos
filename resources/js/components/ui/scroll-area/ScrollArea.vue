<script setup>
import { ScrollAreaRoot } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' }, type: { type: String, default: 'hover' } });
</script>

<template><ScrollAreaRoot :type="type" :class="cn('relative overflow-hidden', $props.class)"><slot /></ScrollAreaRoot></template>
