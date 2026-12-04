<script setup>
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Boxes,
    CalendarDays,
    ChartNoAxesCombined,
    CreditCard,
    PackageSearch,
    UsersRound,
} from '@lucide/vue';
import { reports as reportsIndex } from '@/routes/app';

defineOptions({ layout: { breadcrumbs: [{ title: 'Reports' }] } });

const props = defineProps({ filters: { type: Object, required: true } });

const reports = [
    { key: 'sales_by_cashier', title: 'Sales by cashier', highlight: 'Cashier performance', icon: UsersRound, tone: 'bg-sky-500/10 text-sky-700 dark:text-sky-300' },
    { key: 'sales_by_date', title: 'Sales by date', highlight: 'Daily sales trend', icon: ChartNoAxesCombined, tone: 'bg-violet-500/10 text-violet-700 dark:text-violet-300' },
    { key: 'sales_by_item', title: 'Sales by item', highlight: 'Best performing items', icon: PackageSearch, tone: 'bg-amber-500/10 text-amber-700 dark:text-amber-300' },
    { key: 'stock_movements', title: 'Inventory movements', highlight: 'Stock activity', icon: Boxes, tone: 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' },
    { key: 'transactions', title: 'Transactions by payment', highlight: 'Payment breakdown', icon: CreditCard, tone: 'bg-rose-500/10 text-rose-700 dark:text-rose-300' },
    { key: 'shifts', title: 'Shift reconciliation', highlight: 'Cash accountability', icon: CalendarDays, tone: 'bg-indigo-500/10 text-indigo-700 dark:text-indigo-300' },
];

const reportUrl = (key) => reportsIndex({
    query: { report: key, from: props.filters.from, to: props.filters.to },
}).url;
</script>

<template>
    <Head title="Reports" />

    <main class="mx-auto flex w-full max-w-[1440px] flex-col gap-6 p-4 md:p-8">
        <header class="space-y-1">
            <p class="text-sm text-muted-foreground">Business reporting</p>
            <h1 class="text-2xl font-semibold tracking-tight">Reports</h1>
            <p class="max-w-2xl text-sm text-muted-foreground">Choose a report to open its detailed results.</p>
        </header>

        <section aria-label="Available reports" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <Link
                v-for="report in reports"
                :key="report.key"
                :href="reportUrl(report.key)"
                class="group flex min-h-56 flex-col rounded-xl border border-border bg-card p-5 transition duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <div class="flex items-start justify-between gap-4">
                    <span class="inline-flex size-11 items-center justify-center rounded-xl" :class="report.tone">
                        <component :is="report.icon" class="size-5" aria-hidden="true" />
                    </span>
                    <ArrowRight class="mt-1 size-5 text-muted-foreground transition-transform group-hover:translate-x-1 group-hover:text-foreground" aria-hidden="true" />
                </div>
                <p class="mt-5 text-xs font-semibold uppercase tracking-wide text-muted-foreground">{{ report.highlight }}</p>
                <h2 class="mt-1 text-lg font-semibold tracking-tight">{{ report.title }}</h2>
                <span class="mt-auto pt-4 text-sm font-medium text-primary">Open report</span>
            </Link>
        </section>
    </main>
</template>
