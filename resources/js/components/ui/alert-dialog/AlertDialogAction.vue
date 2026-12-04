<script setup>
import { AlertDialogAction } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><AlertDialogAction :class="cn('inline-flex min-h-11 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground outline-none focus-visible:ring-2 focus-visible:ring-ring', $props.class)"><slot /></AlertDialogAction></template>
