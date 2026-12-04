<script setup>
import Money from '@/components/pos/Money.vue';

defineProps({ sale: { type: Object, required: true } });
</script>

<template>
    <section class="rounded-lg border border-border bg-card p-5 md:p-7">
        <div v-if="sale.status === 'void'" class="mb-5 rounded-md border border-destructive/30 bg-destructive/5 p-4 text-sm"><p class="font-semibold text-destructive">Voided</p><p class="mt-1">{{ sale.void_reason }}</p></div>
        <div class="flex flex-wrap justify-between gap-4 border-b border-border pb-5 text-sm"><div><p class="text-muted-foreground">Cashier</p><p class="mt-1 font-medium">{{ sale.cashier }}</p></div><div><p class="text-muted-foreground">Date</p><p class="mt-1 font-medium">{{ new Date(sale.created_at).toLocaleString() }}</p></div></div>
        <div class="divide-y divide-border">
            <div v-for="(item, i) in sale.items" :key="i" class="flex justify-between gap-4 py-4 text-sm"><div><p class="font-medium">{{ item.name }}</p><p class="mt-1 text-muted-foreground">{{ item.quantity }} × <Money :cents="item.unit_price_cents" /></p></div><span class="font-medium"><Money :cents="item.line_total_cents" /></span></div>
        </div>
        <div class="ml-auto mt-2 max-w-xs space-y-2 border-t border-border pt-4 text-sm"><p class="flex justify-between"><span>Subtotal</span><Money :cents="sale.subtotal_cents" /></p><p class="flex justify-between"><span>Tax</span><Money :cents="sale.tax_total_cents" /></p><p class="flex justify-between pt-2 text-lg font-semibold"><span>Total</span><Money :cents="sale.total_cents" /></p><p class="flex justify-between"><span>Cash received</span><Money :cents="sale.tendered_cents" /></p><p class="flex justify-between"><span>Change</span><Money :cents="sale.change_due_cents" /></p></div>
        <div v-if="sale.payments?.length" class="mt-5 border-t border-border pt-4"><h3 class="text-sm font-semibold">Payments</h3><div class="mt-2 flex flex-col gap-2 text-sm"><p v-for="(payment, index) in sale.payments" :key="index" class="flex justify-between"><span>{{ payment.method }}</span><Money :cents="payment.amount_cents" /></p></div></div>
        <div v-if="sale.refunds?.length" class="mt-5 border-t border-border pt-4"><h3 class="text-sm font-semibold">Refund records</h3><div v-for="refund in sale.refunds" :key="refund.refund_no" class="mt-3 rounded-md bg-muted/40 p-3 text-sm"><div class="flex justify-between gap-3"><span class="font-mono">{{ refund.refund_no }}</span><strong><Money :cents="refund.amount_cents" /></strong></div><p class="mt-1 text-muted-foreground">{{ refund.reason }} · {{ refund.method }} · {{ new Date(refund.created_at).toLocaleString() }}</p></div></div>
    </section>
</template>
