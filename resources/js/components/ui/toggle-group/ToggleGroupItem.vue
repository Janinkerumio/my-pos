<script setup>
import { ToggleGroupItem } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' }, value: { type: String, required: true }, disabled: { type: Boolean, default: false } });
</script>

<template><ToggleGroupItem :value="value" :disabled="disabled" :class="cn('inline-flex min-h-11 items-center justify-center gap-2 rounded-md px-3 text-sm font-medium transition-colors hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 data-[state=on]:bg-accent data-[state=on]:text-accent-foreground', $props.class)"><slot /></ToggleGroupItem></template>
