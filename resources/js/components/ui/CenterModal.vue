<script setup>
import { DialogClose, DialogContent, DialogDescription, DialogOverlay, DialogPortal, DialogRoot, DialogTitle } from 'reka-ui';
import { X } from '@lucide/vue';

const props = defineProps({
    open: { type: Boolean, default: false },
    title: { type: String, required: true },
    description: { type: String, default: '' },
    size: { type: String, default: 'lg' },
});
const emit = defineEmits(['update:open']);
const sizes = {
    md: 'max-w-lg',
    lg: 'max-w-2xl',
    xl: 'max-w-4xl',
};
</script>

<template>
    <DialogRoot :open="props.open" @update:open="emit('update:open', $event)">
        <DialogPortal>
            <DialogOverlay
                class="fixed inset-0 z-50 bg-black/55 backdrop-blur-sm data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=open]:fade-in-0 data-[state=closed]:fade-out-0 motion-reduce:animate-none"
            />
            <DialogContent
                class="fixed left-1/2 top-1/2 z-50 flex max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] -translate-x-1/2 -translate-y-1/2 flex-col overflow-hidden rounded-xl border border-border bg-card text-card-foreground shadow-xl outline-none duration-200 ease-out data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=open]:fade-in-0 data-[state=closed]:fade-out-0 data-[state=open]:zoom-in-95 data-[state=closed]:zoom-out-95 motion-reduce:animate-none motion-reduce:transition-none"
                :class="sizes[props.size] ?? sizes.lg"
            >
                <header class="flex shrink-0 items-start justify-between gap-4 border-b border-border px-6 py-5">
                    <div class="min-w-0">
                        <DialogTitle class="text-lg font-semibold tracking-tight">{{ props.title }}</DialogTitle>
                        <DialogDescription v-if="props.description" class="mt-1 text-sm text-muted-foreground">
                            {{ props.description }}
                        </DialogDescription>
                    </div>
                    <DialogClose as-child>
                        <button type="button" class="inline-flex size-9 shrink-0 items-center justify-center rounded-md text-muted-foreground hover:bg-accent hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="Close dialog">
                            <X class="size-4" />
                        </button>
                    </DialogClose>
                </header>
                <div class="min-h-0 overflow-y-auto p-6">
                    <slot />
                </div>
            </DialogContent>
        </DialogPortal>
    </DialogRoot>
</template>
