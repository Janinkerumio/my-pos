<script setup>
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { useSidebar } from '@/components/ui/sidebar/context';

const { open, isMobile } = useSidebar();
</script>

<template>
    <span class="flex min-w-0 items-center gap-3">
        <AppLogoIcon />
        <span v-if="open || isMobile" class="truncate text-sm font-semibold tracking-wide">My POS</span>
    </span>
</template>
