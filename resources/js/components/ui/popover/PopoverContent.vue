<script setup>
import { PopoverContent } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' }, align: { type: String, default: 'center' }, side: { type: String, default: 'bottom' }, sideOffset: { type: Number, default: 4 } });
</script>

<template><PopoverContent :align="align" :side="side" :side-offset="sideOffset" :class="cn('z-50 w-72 rounded-lg border border-border bg-popover p-4 text-popover-foreground outline-none data-[state=open]:animate-in data-[state=closed]:animate-out', $props.class)"><slot /></PopoverContent></template>
