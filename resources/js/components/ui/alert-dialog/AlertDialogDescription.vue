<script setup>
import { AlertDialogDescription } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><AlertDialogDescription :class="cn('text-sm leading-relaxed text-muted-foreground', $props.class)"><slot /></AlertDialogDescription></template>
