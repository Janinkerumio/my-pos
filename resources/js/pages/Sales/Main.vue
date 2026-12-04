<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { pos, sales as salesIndex } from '@/routes/app';
import Money from '@/components/pos/Money.vue';
import SaleList from '@/pages/Sales/Partials/SaleList.vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Sales' }] } });

const props = defineProps({
    sales: { type: Object, required: true },
    filters: { type: Object, required: true },
    summary: { type: Object, required: true },
    trendingProducts: { type: Array, required: true },
});

const from = ref(props.filters.from);
const to = ref(props.filters.to);

const applyDates = () => router.get(salesIndex().url, {
    from: from.value,
    to: to.value,
}, { preserveState: true, preserveScroll: true, replace: true });
</script>

<template>
    <Head title="Sales" />

    <main class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Sales</h1>
                <p class="mt-1 text-sm text-muted-foreground">Completed transactions, voids, receipts, and sales performance.</p>
            </div>
            <div class="flex flex-wrap items-end gap-3">
                <form class="flex flex-wrap items-end gap-3 rounded-xl border border-border bg-card p-3" @submit.prevent="applyDates">
                    <label class="text-sm font-medium">
                        From
                        <input v-model="from" type="date" required class="mt-1 block h-10 rounded-md border border-input bg-background px-3" />
                    </label>
                    <label class="text-sm font-medium">
                        To
                        <input v-model="to" type="date" required class="mt-1 block h-10 rounded-md border border-input bg-background px-3" />
                    </label>
                    <button type="submit" class="h-10 rounded-md bg-secondary px-4 text-sm font-medium text-secondary-foreground">Apply</button>
                </form>
                <Link :href="pos().url" class="inline-flex h-11 items-center rounded-md bg-primary px-4 font-medium text-primary-foreground">Open terminal</Link>
            </div>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Sales overview">
            <article class="rounded-xl border border-border bg-card p-5">
                <p class="text-sm text-muted-foreground">Sales total</p>
                <p class="mt-2 text-2xl font-semibold"><Money :cents="summary.sales_total_cents" /></p>
            </article>
            <article class="rounded-xl border border-border bg-card p-5">
                <p class="text-sm text-muted-foreground">Completed sales</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums">{{ summary.sales_count.toLocaleString() }}</p>
            </article>
            <article class="rounded-xl border border-border bg-card p-5">
                <p class="text-sm text-muted-foreground">Average sale</p>
                <p class="mt-2 text-2xl font-semibold"><Money :cents="summary.average_sale_cents" /></p>
            </article>
            <article class="rounded-xl border border-border bg-card p-5">
                <p class="text-sm text-muted-foreground">Tax collected</p>
                <p class="mt-2 text-2xl font-semibold"><Money :cents="summary.tax_total_cents" /></p>
            </article>
        </section>

        <section class="overflow-hidden rounded-xl border border-border bg-card" aria-labelledby="trending-products-title">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-border px-5 py-4">
                <div>
                    <h2 id="trending-products-title" class="font-semibold">Trending products</h2>
                    <p class="mt-1 text-sm text-muted-foreground">Top items ranked by quantity sold in this date range.</p>
                </div>
                <span class="text-xs font-medium text-muted-foreground">{{ filters.from }} – {{ filters.to }}</span>
            </header>

            <div v-if="trendingProducts.length" class="grid divide-y divide-border sm:grid-cols-2 sm:divide-y-0 xl:grid-cols-5">
                <article
                    v-for="product in trendingProducts"
                    :key="product.name"
                    class="flex items-start gap-3 p-5"
                    :class="product.rank > 1 ? 'sm:border-l sm:border-border' : ''"
                >
                    <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-muted text-sm font-semibold text-muted-foreground">{{ product.rank }}</span>
                    <div class="min-w-0">
                        <p class="truncate font-medium" :title="product.name">{{ product.name }}</p>
                        <p class="mt-1 text-sm text-muted-foreground">{{ Number(product.quantity).toLocaleString(undefined, { maximumFractionDigits: 3 }) }} sold</p>
                        <p class="mt-2 text-sm font-semibold"><Money :cents="product.total_cents" /></p>
                    </div>
                </article>
            </div>
            <p v-else class="px-5 py-8 text-center text-sm text-muted-foreground">No product sales for these dates.</p>
        </section>

        <SaleList :sales="sales" />
    </main>
</template>
