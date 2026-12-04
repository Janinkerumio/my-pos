<script setup>
import { Cable, DoorOpen, Unplug } from '@lucide/vue';
import { useCashDrawer } from '@/composables/useCashDrawer';
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

const { status, message, supported, baudRate, kickPin, connect, disconnect, openDrawer } = useCashDrawer();
const baudOptions = [9600, 19200, 38400, 57600, 115200].map((value) => ({ value, label: String(value) }));
const pinOptions = [{ value: 0, label: 'Pin 2' }, { value: 1, label: 'Pin 5' }];
</script>

<template>
    <div class="flex min-w-0 flex-col items-start gap-1.5 sm:items-end">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 text-xs text-muted-foreground">
                <span class="size-2 rounded-full" :class="status === 'connected' ? 'bg-success' : 'bg-muted-foreground/40'" />
                {{ status === 'connected' ? 'Printer connected' : 'Drawer not connected' }}
            </span>

            <button
                v-if="status !== 'connected'"
                type="button"
                :disabled="!supported"
                class="inline-flex min-h-10 items-center gap-2 rounded-md border border-border bg-card px-3 text-xs font-medium hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                @click="connect"
            >
                <Cable class="size-4" aria-hidden="true" />
                Connect printer
            </button>
            <template v-else>
                <button type="button" class="inline-flex min-h-10 items-center gap-2 rounded-md border border-border bg-card px-3 text-xs font-medium hover:bg-muted" @click="openDrawer">
                    <DoorOpen class="size-4" aria-hidden="true" />
                    Test drawer
                </button>
                <button type="button" class="grid size-10 place-items-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground" aria-label="Disconnect receipt printer" @click="disconnect">
                    <Unplug class="size-4" aria-hidden="true" />
                </button>
            </template>
        </div>
        <details class="group text-[11px] text-muted-foreground">
            <summary class="cursor-pointer select-none text-right hover:text-foreground">Drawer connection settings</summary>
            <div class="mt-2 flex flex-wrap items-center justify-end gap-2 rounded-md border border-border bg-card p-2">
                <label class="flex items-center gap-1.5">Serial speed
                    <SearchableSelect v-model.number="baudRate" :options="baudOptions" button-class="h-8 w-32 px-2 text-xs" search-placeholder="Search speeds..." />
                </label>
                <label class="flex items-center gap-1.5">Drawer pin
                    <SearchableSelect v-model.number="kickPin" :options="pinOptions" button-class="h-8 w-24 px-2 text-xs" search-placeholder="Search pins..." />
                </label>
            </div>
        </details>
        <p v-if="message" role="status" class="max-w-sm text-right text-[11px] leading-4 text-muted-foreground">{{ message }}</p>
        <p v-else-if="!supported" class="max-w-sm text-right text-[11px] leading-4 text-muted-foreground">Direct serial access requires a supported desktop browser on localhost or HTTPS.</p>
    </div>
</template>
