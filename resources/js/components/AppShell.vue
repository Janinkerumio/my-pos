<script setup>
import SidebarProvider from '@/components/ui/sidebar/SidebarProvider.vue';
</script>

<template>
    <SidebarProvider>
        <a href="#main-content" class="sr-only z-[100] rounded-md bg-primary px-4 py-3 text-primary-foreground focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>
        <div class="flex min-h-svh w-full bg-background text-foreground">
            <slot />
        </div>
    </SidebarProvider>
</template>
