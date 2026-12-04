<script setup>
import CenterModal from '@/components/ui/CenterModal.vue';
import { useConfirmation } from '@/composables/useConfirmation';

const { dialog, settle } = useConfirmation();
</script>

<template>
    <CenterModal
        :open="dialog.open"
        :title="dialog.title"
        :description="dialog.description"
        size="md"
        @update:open="(open) => !open && settle(false)"
    >
        <footer class="flex justify-end gap-2">
            <button
                type="button"
                class="min-h-10 rounded-md border border-border px-4 text-sm font-medium hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                @click="settle(false)"
            >
                Cancel
            </button>
            <button
                type="button"
                class="min-h-10 rounded-md px-4 text-sm font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                :class="dialog.variant === 'destructive' ? 'bg-destructive text-destructive-foreground hover:bg-destructive/90' : 'bg-primary text-primary-foreground hover:bg-primary/90'"
                @click="settle(true)"
            >
                {{ dialog.confirmText }}
            </button>
        </footer>
    </CenterModal>
</template>
