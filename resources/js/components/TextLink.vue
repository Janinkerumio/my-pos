<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: { type: [String, Object], required: true },
    tabindex: { type: [String, Number], default: undefined },
});
</script>

<template>
    <Link :href="href" :tabindex="tabindex" class="font-medium text-primary underline underline-offset-4 hover:text-primary/80">
        <slot />
    </Link>
</template>
