<script setup>
import { PanelLeft } from '@lucide/vue';
import { useSidebar } from './context';

const { toggleSidebar } = useSidebar();
</script>

<template>
    <button
        type="button"
        class="inline-flex size-11 items-center justify-center rounded-md text-muted-foreground transition hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
        aria-label="Toggle sidebar"
        title="Toggle sidebar (Ctrl/Cmd+B)"
        @click="toggleSidebar"
    >
        <PanelLeft class="size-4" />
    </button>
</template>
