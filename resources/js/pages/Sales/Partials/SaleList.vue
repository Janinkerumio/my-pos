<script setup>
import { Link } from '@inertiajs/vue3';
import { details } from '@/routes/app/sales';
import Money from '@/components/pos/Money.vue';
import ListPagination from '@/components/ListPagination.vue';

defineProps({ sales: { type: Object, required: true } });
const date = (value) => new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value));
</script>

<template>
    <section class="overflow-hidden rounded-lg border border-border bg-card">
        <div v-if="!sales.data?.length" class="p-10 text-center"><h2 class="font-medium">No completed sales yet</h2><p class="mt-1 text-sm text-muted-foreground">Completed cashier transactions will appear here.</p></div>
        <div v-else class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-muted/40 text-muted-foreground"><tr><th class="px-5 py-3 font-medium">Receipt</th><th class="px-5 py-3 font-medium">Date</th><th class="px-5 py-3 font-medium">Cashier</th><th class="px-5 py-3 text-right font-medium">Total</th><th class="px-5 py-3"></th></tr></thead>
                <tbody class="divide-y divide-border">
                    <tr v-for="sale in sales.data" :key="sale.id">
                        <td class="px-5 py-4 font-mono font-medium">{{ sale.receipt_no }}</td><td class="px-5 py-4 text-muted-foreground">{{ date(sale.created_at) }}</td><td class="px-5 py-4">{{ sale.cashier }}</td>
                        <td class="px-5 py-4 text-right"><Money :cents="sale.total_cents" /><span v-if="sale.status === 'void'" class="ml-2 rounded-full bg-destructive/10 px-2 py-1 text-xs text-destructive">Void</span></td><td class="px-5 py-4 text-right"><Link :href="details(sale.id).url" class="font-medium underline-offset-4 hover:underline">View receipt</Link></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <ListPagination :paginator="sales" label="Sales" />
    </section>
</template>
