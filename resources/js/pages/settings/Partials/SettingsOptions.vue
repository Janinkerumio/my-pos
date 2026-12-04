<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

defineProps({ sections: { type: Array, required: true } });
</script>

<template>
    <section aria-label="Settings options" class="p-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <Link
            v-for="section in sections"
            :key="section.title"
            :href="section.href"
            class="group flex min-h-44 flex-col rounded-xl border border-border bg-card p-5 transition-colors hover:bg-muted/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
        >
            <component :is="section.icon" class="size-5 text-muted-foreground" aria-hidden="true" />
            <span class="mt-5 flex items-center justify-between gap-3 font-semibold">
                {{ section.title }}
                <ArrowRight class="size-4 text-muted-foreground transition-transform group-hover:translate-x-1" aria-hidden="true" />
            </span>
            <span class="mt-2 text-sm leading-6 text-muted-foreground">{{ section.description }}</span>
        </Link>
    </section>
</template>
