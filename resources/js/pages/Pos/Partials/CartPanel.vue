<script setup>
import { ref } from 'vue';
import { CreditCard } from '@lucide/vue';
import CartLine from '@/components/pos/CartLine.vue';
import Money from '@/components/pos/Money.vue';

defineProps({
    items: { type: Array, default: () => [] },
    total: { type: Number, default: 0 },
    shift: { type: Object, default: null },
    busy: { type: Boolean, default: false },
    hasCashMethod: { type: Boolean, default: false },
});
const emit = defineEmits(['start-shift', 'adjust', 'quantity', 'remove', 'pay', 'hold']);
const openingCash = ref('');
</script>

<template>
    <aside class="flex w-full flex-col border-t border-border bg-card lg:sticky lg:top-16 lg:h-[calc(100svh-4rem)] lg:self-start lg:w-[420px] lg:border-l lg:border-t-0">
        <div class="flex min-h-16 items-center justify-between border-b border-border px-5">
            <h2 class="font-semibold">Current sale</h2>
            <span class="text-sm text-muted-foreground">{{ items.length }} items</span>
        </div>
        <div v-if="!shift" class="m-5 rounded-lg border border-border p-5">
            <h3 class="font-medium">Open cashier shift</h3>
            <p class="mt-1 text-sm text-muted-foreground">Enter the cash float before starting sales.</p>
            <label class="mt-4 block text-sm">Opening cash (PHP)
                <input v-model="openingCash" type="number" min="0" step="0.01" class="mt-2 h-12 w-full rounded-md border border-input bg-background px-3" />
            </label>
            <button @click="emit('start-shift', Math.round((Number(openingCash) || 0) * 100))" :disabled="busy" class="mt-3 h-12 w-full rounded-md bg-primary font-medium text-primary-foreground disabled:opacity-50">Open shift</button>
        </div>
        <div v-else-if="!items.length" class="grid flex-1 place-items-center p-8 text-center text-sm text-muted-foreground">
            The cart is empty. Select products to start a sale.
        </div>
        <div v-else class="min-h-0 flex-1 divide-y divide-border overflow-y-auto">
            <CartLine v-for="item in items" :key="item.id" :item="item" @adjust="(item, amount) => emit('adjust', item, amount)" @quantity="(item, quantity) => emit('quantity', item, quantity)" @remove="emit('remove', $event)" />
        </div>
        <div class="sticky bottom-0 border-t mt-auto border-border bg-card p-5">
            <div class="flex justify-between text-lg font-semibold">
                <span>Total</span>
                <Money :cents="total" />
            </div>
            <button v-if="shift && items.length" @click="emit('hold')" :disabled="busy" class="mt-4 h-11 w-full rounded-md border border-border font-medium hover:bg-muted disabled:opacity-50">
                Hold ticket
            </button>
            <button @click="emit('pay')" :disabled="!shift || !items.length || !hasCashMethod" class="mt-4 flex h-14 w-full items-center justify-center gap-2 rounded-md bg-primary font-semibold text-primary-foreground disabled:opacity-40">
                <CreditCard class="size-5" />Take payment
            </button>
            <p v-if="!hasCashMethod" class="mt-2 text-xs text-destructive">Add an active payment method to accept payment.</p>
        </div>
    </aside>
</template>
