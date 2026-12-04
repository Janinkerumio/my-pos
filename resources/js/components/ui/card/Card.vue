<script setup>
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><section :class="cn('rounded-lg border border-border bg-card text-card-foreground', $props.class)"><slot /></section></template>
