<script setup>
import { Link } from '@inertiajs/vue3';
import { toUrl } from '@/lib/utils';

defineProps({
    breadcrumbs: { type: Array, default: () => [] },
});
</script>

<template>
    <nav aria-label="Breadcrumb" class="hidden items-center gap-2 text-sm sm:flex">
        <template v-for="(item, index) in breadcrumbs" :key="item.title">
            <span v-if="index" class="text-muted-foreground">/</span>
            <Link v-if="item.href && index < breadcrumbs.length - 1" :href="toUrl(item.href)" class="text-muted-foreground hover:text-foreground">
                {{ item.title }}
            </Link>
            <span v-else :aria-current="index === breadcrumbs.length - 1 ? 'page' : undefined" class="font-medium">
                {{ item.title }}
            </span>
        </template>
    </nav>
</template>
