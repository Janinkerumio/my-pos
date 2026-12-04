<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    paginator: { type: Object, required: true },
    label: { type: String, default: 'Results' },
});

const displayLabel = (label) => label.replace('&laquo;', '←').replace('&raquo;', '→');
</script>

<template>
    <nav v-if="paginator.total > paginator.per_page" class="flex flex-wrap items-center justify-between gap-3 border-t border-border px-4 py-4" :aria-label="`${label} pages`">
        <p class="text-sm text-muted-foreground">Showing <span class="font-medium text-foreground">{{ paginator.from }}–{{ paginator.to }}</span> of <span class="font-medium text-foreground">{{ paginator.total }}</span></p>
        <div class="flex flex-wrap items-center gap-1">
            <template v-for="link in paginator.links" :key="`${label}-${link.label}`">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-md border border-border px-3 text-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    :class="link.active ? 'bg-primary text-primary-foreground hover:bg-primary/90' : ''"
                    :aria-current="link.active ? 'page' : undefined"
                    :aria-label="displayLabel(link.label)"
                >
                    {{ displayLabel(link.label) }}
                </Link>
                <span v-else class="inline-flex min-h-10 min-w-10 cursor-not-allowed items-center justify-center rounded-md border border-border px-3 text-sm text-muted-foreground opacity-50" aria-disabled="true">
                    {{ displayLabel(link.label) }}
                </span>
            </template>
        </div>
    </nav>
</template>
