<script setup>
import { AlertDialogCancel } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><AlertDialogCancel :class="cn('inline-flex min-h-11 items-center justify-center rounded-md border border-input bg-background px-4 text-sm font-medium outline-none hover:bg-accent focus-visible:ring-2 focus-visible:ring-ring', $props.class)"><slot /></AlertDialogCancel></template>
