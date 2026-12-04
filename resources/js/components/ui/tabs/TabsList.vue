<script setup>
import { TabsList } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><TabsList :class="cn('inline-flex min-h-11 items-center justify-start gap-1 rounded-md bg-muted p-1 text-muted-foreground', $props.class)"><slot /></TabsList></template>
