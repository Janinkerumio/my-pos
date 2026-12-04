<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { ArrowLeft, Printer } from '@lucide/vue';
import { reports as reportsIndex } from '@/routes/app';
import { print as printReport } from '@/routes/app/reports';
import ReportTable from '@/pages/Reports/Partials/ReportTable.vue';
import ReportSummary from '@/pages/Reports/Partials/ReportSummary.vue';

const props = defineProps({
    filters: { type: Object, required: true },
    reportKey: { type: String, required: true },
    results: { type: Object, required: true },
    summary: { type: Array, required: true },
});

const from = ref(props.filters.from);
const to = ref(props.filters.to);

const reportDefinitions = {
    sales_by_cashier: {
        title: 'Sales by cashier',
        description: 'Completed sales grouped by cashier, including transaction totals and collected tax.',
        emptyMessage: 'No sales by cashier for these dates.',
        page: 'cashier_page',
        columns: [
            { key: 'cashier', label: 'Cashier' },
            { key: 'sales_count', label: 'Transactions', align: 'right' },
            { key: 'total_cents', label: 'Sales total', type: 'money', align: 'right' },
            { key: 'tax_cents', label: 'Tax collected', type: 'money', align: 'right' },
        ],
    },
    sales_by_date: {
        title: 'Sales by date',
        description: 'Daily transaction count, completed sales total, and collected tax.',
        emptyMessage: 'No completed sales for these dates.',
        page: 'date_page',
        columns: [
            { key: 'date', label: 'Date', type: 'date' },
            { key: 'sales_count', label: 'Transactions', align: 'right' },
            { key: 'total_cents', label: 'Sales total', type: 'money', align: 'right' },
            { key: 'tax_cents', label: 'Tax collected', type: 'money', align: 'right' },
        ],
    },
    sales_by_item: {
        title: 'Sales by item',
        description: 'Quantity and net sales grouped by the item name recorded on each completed sale.',
        emptyMessage: 'No item sales for these dates.',
        page: 'item_page',
        columns: [
            { key: 'item', label: 'Item' },
            { key: 'quantity', label: 'Quantity sold', type: 'quantity', align: 'right' },
            { key: 'transaction_count', label: 'Transactions', align: 'right' },
            { key: 'discount_cents', label: 'Discounts', type: 'money', align: 'right' },
            { key: 'tax_cents', label: 'Tax', type: 'money', align: 'right' },
            { key: 'total_cents', label: 'Sales total', type: 'money', align: 'right' },
        ],
    },
    stock_movements: {
        title: 'Inventory movements',
        description: 'Stock received, removed, sold, and restored. Sale references are included when available.',
        emptyMessage: 'No stock movements for these dates.',
        page: 'movement_page',
        columns: [
            { key: 'date', label: 'Date / time', type: 'datetime' },
            { key: 'product', label: 'Product', secondary: 'reference' },
            { key: 'type', label: 'Movement', type: 'humanize' },
            { key: 'quantity', label: 'Quantity', type: 'quantity', align: 'right' },
            { key: 'user', label: 'Recorded by', secondary: 'note' },
        ],
    },
    transactions: {
        title: 'Transactions by payment',
        description: 'Completed sale payments grouped by payment method and type, such as cash or card.',
        emptyMessage: 'No payment transactions for these dates.',
        page: 'payment_page',
        columns: [
            { key: 'method', label: 'Payment method', secondary: 'type' },
            { key: 'transaction_count', label: 'Transactions', align: 'right' },
            { key: 'payment_count', label: 'Payment lines', align: 'right' },
            { key: 'total_cents', label: 'Collected', type: 'money', align: 'right' },
        ],
    },
    shifts: {
        title: 'Shift reconciliation',
        description: 'Shift sales, cash expectations, counted cash, variances, and recorded cash movements.',
        emptyMessage: 'No shifts opened for these dates.',
        page: 'shift_page',
        columns: [
            { key: 'cashier', label: 'Cashier' },
            { key: 'status', label: 'Status', type: 'status' },
            { key: 'opened_at', label: 'Opened', type: 'datetime' },
            { key: 'closed_at', label: 'Closed', type: 'datetime' },
            { key: 'sales_count', label: 'Sales', align: 'right' },
            { key: 'sales_total_cents', label: 'Sales total', type: 'money', align: 'right' },
            { key: 'opening_float_cents', label: 'Opening float', type: 'money', align: 'right' },
            { key: 'expected_cash_cents', label: 'Expected cash', type: 'money', align: 'right' },
            { key: 'counted_cash_cents', label: 'Counted cash', type: 'money', align: 'right' },
            { key: 'variance_cents', label: 'Variance', type: 'money', align: 'right' },
            { key: 'cash_in_cents', label: 'Cash in', type: 'money', align: 'right' },
            { key: 'cash_out_cents', label: 'Cash out', type: 'money', align: 'right' },
        ],
    },
};

const report = reportDefinitions[props.reportKey];
const backUrl = reportsIndex({ query: { from: from.value, to: to.value } }).url;
const printUrl = computed(() => printReport({
    query: { report: props.reportKey, from: from.value, to: to.value },
}).url);

const applyDates = () => router.get(reportsIndex().url, {
    report: props.reportKey,
    from: from.value,
    to: to.value,
}, { preserveState: true, preserveScroll: true, replace: true });
</script>

<template>
    <Head :title="report.title" />

    <main class="mx-auto flex w-full max-w-[1440px] flex-col gap-6 p-4 md:p-8">
        <Link :href="backUrl" class="inline-flex w-fit items-center gap-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">
            <ArrowLeft class="size-4" aria-hidden="true" />
            All reports
        </Link>

        <header class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-sm text-muted-foreground">Report details</p>
                <h1 class="text-2xl font-semibold tracking-tight">{{ report.title }}</h1>
                <p class="max-w-3xl text-sm text-muted-foreground">{{ report.description }}</p>
            </div>

            <div class="flex flex-wrap items-end gap-3">
                <form class="flex flex-wrap items-end gap-3 rounded-xl border border-border bg-card p-3" @submit.prevent="applyDates">
                    <label class="text-sm font-medium">From<input v-model="from" type="date" required class="mt-1 block h-10 rounded-md border border-input bg-background px-3" /></label>
                    <label class="text-sm font-medium">To<input v-model="to" type="date" required class="mt-1 block h-10 rounded-md border border-input bg-background px-3" /></label>
                    <button type="submit" class="h-10 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground">Apply dates</button>
                </form>
                <a :href="printUrl" target="_blank" rel="noreferrer" class="inline-flex h-10 items-center gap-2 rounded-md border border-border bg-card px-4 text-sm font-medium transition-colors hover:bg-muted">
                    <Printer class="size-4" aria-hidden="true" />
                    Print report
                </a>
            </div>
        </header>

        <ReportSummary :items="summary" />

        <ReportTable
            :title="report.title"
            :description="report.description"
            :paginator="results"
            :columns="report.columns"
            :empty-message="report.emptyMessage"
        />
    </main>
</template>
