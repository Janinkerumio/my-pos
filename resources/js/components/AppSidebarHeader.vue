<script setup>
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import SidebarTrigger from '@/components/ui/sidebar/SidebarTrigger.vue';

defineProps({ breadcrumbs: { type: Array, default: () => [] } });
</script>

<template>
    <header class="flex h-14 shrink-0 items-center gap-3 border-b border-border/70 px-4">
        <SidebarTrigger />
        <Breadcrumbs :breadcrumbs="breadcrumbs" />
    </header>
</template>
