<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ArrowUpRight, ChartNoAxesCombined, Clock3, Package, Receipt, ReceiptText, ShoppingCart, SlidersHorizontal, Users, Warehouse } from '@lucide/vue';
import { usePage } from '@inertiajs/vue3';
import Money from '@/components/pos/Money.vue';
import { dashboard, inventory, masterfile, pos, products, reports, sales as salesIndex, shifts, users } from '@/routes/app';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

const props = defineProps({
    sales: { type: Object, required: true },
    activeShift: { type: Object, required: true },
});

const page = usePage();
const shortcuts = computed(() => {
    const user = page.props.auth?.user;
    const permissions = user?.permissions ?? [];
    const hasModule = (module) => permissions.some((permission) => permission.startsWith(`${module}.`));
    const modules = ['pos', 'sales', 'products', 'inventory', 'shifts', 'reports', 'users', 'masterfile'];
    const accessibleModules = modules.filter(hasModule);
    const hasElevatedAccess = user?.isSuperAdmin
        || permissions.includes('users.manage')
        || permissions.includes('masterfile.manage')
        || accessibleModules.length > 4;

    if (hasElevatedAccess || accessibleModules.length === 0) return [];

    const options = [
        { module: 'pos', title: 'Open POS', description: 'Start or resume a sale', href: pos(), icon: ShoppingCart },
        { module: 'sales', title: 'Sales', description: 'Review completed transactions', href: salesIndex(), icon: Receipt },
        { module: 'shifts', title: 'Shifts', description: 'Check your shift and cash movements', href: shifts(), icon: Clock3 },
        { module: 'products', title: 'Products', description: 'Find and manage products', href: products(), icon: Package },
        { module: 'inventory', title: 'Inventory', description: 'Review stock levels', href: inventory(), icon: Warehouse },
        { module: 'reports', title: 'Reports', description: 'Review business reports', href: reports(), icon: ChartNoAxesCombined },
        { module: 'users', title: 'Users', description: 'Manage workspace users', href: users(), icon: Users },
        { module: 'masterfile', title: 'Master File', description: 'Manage reference records', href: masterfile(), icon: SlidersHorizontal },
    ];

    return options.filter((option) => hasModule(option.module));
});

const peakSales = computed(() => Math.max(1, ...props.sales.byHour.map((hour) => hour.total_cents)));
const barHeight = (total) => total > 0 ? Math.max(7, (total / peakSales.value) * 100) : 3;
const todayLabel = new Intl.DateTimeFormat('en-PH', { dateStyle: 'full' }).format(new Date());
const currencyFormatter = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
const formatCurrency = (cents) => currencyFormatter.format(cents / 100);
const formatDateTime = (value) => value
    ? new Intl.DateTimeFormat('en-PH', { hour: 'numeric', minute: '2-digit' }).format(new Date(value))
    : '—';

const activeShiftLabel = computed(() => {
    if (!props.activeShift.canView) return 'No access';
    if (props.activeShift.canViewAll) return props.activeShift.count.toLocaleString();
    return props.activeShift.count > 0 ? 'Open' : 'None';
});
const activeShiftDescription = computed(() => {
    if (!props.activeShift.canView) return 'Shift information is not available to your account';
    if (props.activeShift.canViewAll) return 'Open shifts across the workspace';
    return props.activeShift.openedAt
        ? `Your shift opened at ${formatDateTime(props.activeShift.openedAt)}`
        : 'You do not have an open shift';
});
</script>

<template>
    <Head title="Dashboard" />

    <main class="mx-auto flex w-full max-w-[1440px] flex-1 flex-col gap-6 p-4 md:p-8">
        <header class="flex flex-wrap items-end justify-between gap-3">
            <div class="space-y-1">
                <p class="text-sm text-muted-foreground">Your workspace</p>
                <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
            </div>
            <p class="text-sm text-muted-foreground">{{ todayLabel }}</p>
        </header>

        <section v-if="shortcuts.length" aria-label="Quick actions" class="space-y-3">
            <div>
                <h2 class="text-lg font-semibold tracking-tight">Quick actions</h2>
                <p class="text-sm text-muted-foreground">Shortcuts to the modules available to you.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <Link
                    v-for="shortcut in shortcuts"
                    :key="shortcut.module"
                    :href="shortcut.href"
                    class="group flex items-center gap-3 rounded-xl border border-border bg-card p-4 transition-colors hover:border-primary/40 hover:bg-muted/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground transition-colors group-hover:bg-primary/10 group-hover:text-primary">
                        <component :is="shortcut.icon" class="size-5" aria-hidden="true" />
                    </span>
                    <span class="min-w-0">
                        <span class="block font-medium">{{ shortcut.title }}</span>
                        <span class="mt-0.5 block truncate text-xs text-muted-foreground">{{ shortcut.description }}</span>
                    </span>
                    <ArrowUpRight class="ml-auto size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                </Link>
            </div>
        </section>

        <section class="grid gap-4 xl:grid-cols-[minmax(0,1.55fr)_minmax(18rem,1fr)]" aria-label="Today's performance">
            <article class="flex min-h-80 flex-col justify-between rounded-xl border border-border bg-card p-5 md:p-7">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm text-muted-foreground">Today's sales</p>
                        <p v-if="sales.canView" class="mt-3 text-4xl font-semibold tracking-tight tabular-nums"><Money :cents="sales.total_cents" /></p>
                        <p v-else class="mt-3 text-lg font-medium text-muted-foreground">Sales data unavailable</p>
                    </div>
                    <Link v-if="sales.canView" :href="salesIndex()" class="inline-flex items-center gap-1 rounded-md border border-border px-3 py-2 text-sm font-medium transition-colors hover:bg-muted">
                        Sales history <ArrowUpRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>

                <div v-if="sales.canView" class="mt-8 flex h-36 items-end gap-1.5 sm:gap-2" role="img" aria-label="Hourly completed sales today">
                    <div v-for="hour in sales.byHour" :key="hour.hour" class="group relative flex h-full min-w-0 flex-1 items-end">
                        <span
                            class="w-full rounded-t-sm bg-primary/70 transition-colors group-hover:bg-primary"
                            :class="hour.total_cents > 0 ? '' : 'bg-muted'"
                            :style="{ height: `${barHeight(hour.total_cents)}%` }"
                            :title="`${hour.label}: ${formatCurrency(hour.total_cents)}`"
                        />
                    </div>
                </div>
                <div v-else class="mt-8 grid h-36 place-items-center rounded-md border border-dashed border-border text-sm text-muted-foreground">
                    You do not have permission to view sales.
                </div>
                <div class="mt-3 flex justify-between text-xs text-muted-foreground"><span>12 AM</span><span>6 AM</span><span>12 PM</span><span>6 PM</span><span>11 PM</span></div>
            </article>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                <article class="rounded-xl border border-border bg-card p-5">
                    <p class="text-sm text-muted-foreground">Transactions</p>
                    <p class="mt-4 text-2xl font-semibold tabular-nums">{{ sales.canView ? sales.count.toLocaleString() : '—' }}</p>
                    <p class="mt-2 text-xs text-muted-foreground">Today's completed sales</p>
                </article>
                <article class="rounded-xl border border-border bg-card p-5">
                    <p class="text-sm text-muted-foreground">Average sale</p>
                    <p class="mt-4 text-2xl font-semibold tabular-nums"><Money v-if="sales.canView" :cents="sales.average_cents" /><span v-else>—</span></p>
                    <p class="mt-2 text-xs text-muted-foreground">Based on completed sales today</p>
                </article>
                <article class="rounded-xl border border-border bg-card p-5 sm:col-span-2 xl:col-span-1">
                    <p class="text-sm text-muted-foreground">{{ activeShift.canViewAll ? 'Active shifts' : 'Your shift' }}</p>
                    <p class="mt-4 text-2xl font-semibold">{{ activeShiftLabel }}</p>
                    <p class="mt-2 text-xs text-muted-foreground">{{ activeShiftDescription }}</p>
                </article>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-border bg-card" aria-labelledby="recent-sales-title">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4">
                <div>
                    <h2 id="recent-sales-title" class="font-semibold">Recent sales</h2>
                    <p class="mt-1 text-sm text-muted-foreground">Latest completed sales recorded today.</p>
                </div>
                <Link v-if="sales.canView" :href="salesIndex()" class="text-sm font-medium text-primary hover:underline">View all sales</Link>
            </header>

            <div v-if="sales.recent.length" class="divide-y divide-border">
                <article v-for="sale in sales.recent" :key="sale.id" class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="inline-flex size-10 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground">
                            <ReceiptText class="size-5" aria-hidden="true" />
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-medium">{{ sale.receipt_no || `Sale #${sale.id}` }}</p>
                            <p class="mt-1 flex items-center gap-1.5 text-xs text-muted-foreground">
                                <Clock3 class="size-3.5" aria-hidden="true" />
                                {{ formatDateTime(sale.created_at) }}
                                <span v-if="sale.cashier">· {{ sale.cashier }}</span>
                            </p>
                        </div>
                    </div>
                    <p class="font-semibold tabular-nums"><Money :cents="sale.total_cents" /></p>
                </article>
            </div>
            <div v-else class="grid min-h-32 place-items-center px-5 py-8 text-center text-sm text-muted-foreground">
                {{ sales.canView ? 'No completed sales recorded today.' : 'Sales activity is not available to your account.' }}
            </div>
        </section>
    </main>
</template>
