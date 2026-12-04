<script setup>
import { TabsContent } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><TabsContent :class="cn('mt-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring', $props.class)"><slot /></TabsContent></template>
