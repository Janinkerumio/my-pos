<script setup>
import { Printer, X } from '@lucide/vue';
import Money from '@/components/pos/Money.vue';

defineProps({
    receipt: { type: Object, default: null },
    autoPrintBlocked: { type: Boolean, default: false },
});
const emit = defineEmits(['close', 'print']);
</script>

<template>
    <div v-if="receipt" class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" @click.self="emit('close')">
        <section class="max-h-[90svh] w-full max-w-md overflow-y-auto rounded-lg border border-border bg-card p-6 print:max-h-none print:border-0" aria-labelledby="receipt-title">
            <div class="flex justify-end gap-2 print:hidden">
                <button @click="emit('print')" class="inline-flex h-10 items-center gap-2 rounded-md border border-border px-3 text-sm">
                    <Printer class="size-4" />Print
                </button>
                <button @click="emit('close')" class="grid size-10 place-items-center rounded-md hover:bg-muted" aria-label="Close receipt">
                    <X class="size-5" />
                </button>
            </div>
            <p v-if="autoPrintBlocked" role="status" class="mb-4 rounded-md border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-sm text-foreground print:hidden">
                Your browser blocked automatic printing. Select Print to open the receipt.
            </p>
            <div class="text-center">
                <h2 class="text-xl font-semibold">{{ receipt.store?.name }}</h2>
                <p v-if="receipt.store?.address" class="mt-1 whitespace-pre-line text-sm text-muted-foreground">{{ receipt.store.address }}</p>
                <p v-if="receipt.store?.operation_started_at" class="mt-1 text-xs text-muted-foreground">Operating since {{ new Intl.DateTimeFormat('en-PH', { dateStyle: 'long' }).format(new Date(`${receipt.store.operation_started_at}T00:00:00`)) }}</p>
            </div>
            <div class="mt-5 text-center">
                <h2 id="receipt-title" class="text-xl font-semibold">
                    Sale complete
                </h2>
                <p class="mt-1 font-mono text-sm">
                    {{ receipt.receipt_no }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ new Date(receipt.created_at).toLocaleString() }}
                </p>
            </div>
            <div class="my-5 divide-y divide-border border-y border-border">
                <div v-for="(item, index) in receipt.items" :key="index" class="flex justify-between gap-3 py-3 text-sm">
                    <span>{{ item.quantity }} × {{ item.name }}</span>
                    <strong>
                        <Money :cents="item.line_total_cents" />
                    </strong>
                </div>
            </div>
            <div v-if="receipt.discount_total_cents > 0" class="mb-3 grid gap-1 text-sm">
                <p class="flex justify-between"><span>Discount</span><Money :cents="receipt.discount_total_cents" /></p>
            </div>
            <p class="flex justify-between text-lg font-semibold">
                <span>Total</span>
                <Money :cents="receipt.total_cents" />
            </p>
            <p class="mt-3 flex justify-between text-sm">
                <span>Cash received</span>
                <Money :cents="receipt.tendered_cents" />
            </p>
            <p class="mt-1 flex justify-between text-sm">
                <span>Change</span>
                <Money :cents="receipt.change_due_cents" />
            </p>
            <button @click="emit('close')" class="mt-6 h-12 w-full rounded-md border border-border font-medium">
                New sale
            </button>
        </section>
    </div>
</template>
