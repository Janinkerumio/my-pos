<script setup>
import { DialogContent, DialogOverlay, DialogPortal, DialogRoot, DialogTitle } from 'reka-ui';
import { useSidebar } from './context';

defineProps({
    variant: { type: String, default: 'inset' },
});

const { isMobile, open, openMobile, state, setOpenMobile } = useSidebar();
</script>

<template>
    <DialogRoot v-if="isMobile" v-model:open="openMobile">
        <DialogPortal>
            <DialogOverlay class="fixed inset-0 z-40 bg-black/40" />
            <DialogContent
                data-sidebar="sidebar"
                :data-state="openMobile ? 'expanded' : 'collapsed'"
                :data-variant="variant"
                class="fixed inset-y-0 left-0 z-50 flex w-[18rem] flex-col overflow-y-auto border-r border-sidebar-border bg-sidebar text-sidebar-foreground shadow-xl outline-none"
                @close-auto-focus="setOpenMobile(false)"
            >
                <DialogTitle class="sr-only">Main navigation</DialogTitle>
                <slot :state="state" :is-mobile="true" />
            </DialogContent>
        </DialogPortal>
    </DialogRoot>
    <aside
        v-else
        data-sidebar="sidebar"
        :data-state="state"
        :data-variant="variant"
        :class="['sticky top-0 flex h-svh shrink-0 flex-col overflow-y-auto border-r border-sidebar-border bg-sidebar text-sidebar-foreground transition-[width] duration-200', open ? 'w-64' : 'w-16']"
    >
        <slot :state="state" :is-mobile="false" />
    </aside>
</template>
