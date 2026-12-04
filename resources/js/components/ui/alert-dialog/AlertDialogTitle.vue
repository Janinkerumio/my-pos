<script setup>
import { AlertDialogTitle } from 'reka-ui';
import { cn } from '@/lib/utils';
defineProps({ class: { type: String, default: '' } });
</script>

<template><AlertDialogTitle :class="cn('text-lg font-semibold tracking-tight', $props.class)"><slot /></AlertDialogTitle></template>
