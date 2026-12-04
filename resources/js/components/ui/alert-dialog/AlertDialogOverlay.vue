<script setup>
import { AlertDialogOverlay } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><AlertDialogOverlay :class="cn('fixed inset-0 z-50 bg-black/45 data-[state=open]:animate-in data-[state=closed]:animate-out', $props.class)" /></template>
