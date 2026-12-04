<script setup>
import { Minus, Plus, Trash2 } from '@lucide/vue';
import Money from '@/components/pos/Money.vue';

defineProps({ item: { type: Object, required: true } });
defineEmits(['adjust', 'quantity', 'remove']);
</script>

<template>
    <div class="flex items-center gap-3 px-5 py-4">
        <div class="min-w-0 flex-1"><p class="truncate text-sm font-medium">{{ item.name }}</p><p class="mt-1 text-sm text-muted-foreground"><Money :cents="item.price_cents" /> / {{ item.unit }}</p></div>
        <div class="flex items-center gap-1">
            <button @click="$emit('adjust', item, -1)" class="grid size-10 place-items-center rounded-md border border-border" aria-label="Decrease quantity"><Minus class="size-4" /></button>
            <input :value="item.quantity" @change="$emit('quantity', item, Number($event.target.value))" type="number" min="0.001" step="0.001" class="h-10 w-16 rounded-md border border-input bg-background text-center text-sm tabular-nums" :aria-label="`Quantity for ${item.name}`" />
            <button @click="$emit('adjust', item, 1)" class="grid size-10 place-items-center rounded-md border border-border" aria-label="Increase quantity"><Plus class="size-4" /></button>
        </div>
        <button @click="$emit('remove', item)" class="grid size-10 place-items-center rounded-md text-muted-foreground hover:bg-muted" aria-label="Remove item"><Trash2 class="size-4" /></button>
    </div>
</template>
