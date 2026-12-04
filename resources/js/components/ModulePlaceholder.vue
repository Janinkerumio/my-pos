<script setup>
import { Head } from '@inertiajs/vue3';
defineProps({ title: { type: String, required: true }, description: { type: String, default: 'This module is part of the POS foundation. Its workflow is scheduled for a later roadmap step.' } });
</script>

<template>
    <Head :title="title" />
    <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-4 p-4 md:p-8">
        <header class="space-y-1"><p class="text-sm text-muted-foreground">POS workspace</p><h1 class="text-2xl font-semibold tracking-tight">{{ title }}</h1></header>
        <section class="rounded-lg border border-dashed border-border bg-card p-8"><p class="text-sm text-muted-foreground">{{ description }}</p></section>
    </div>
</template>
