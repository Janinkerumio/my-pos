<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, ChartNoAxesCombined, Check, Package, ReceiptText, ShieldCheck, ShoppingCart, Sparkles } from '@lucide/vue';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { dashboard } from '@/routes/app';
import { home, login } from '@/routes';

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));
const entryHref = computed(() => isAuthenticated.value ? dashboard() : login());
const entryLabel = computed(() => isAuthenticated.value ? 'Open dashboard' : 'Sign in to your workspace');

const features = [
    {
        icon: ShoppingCart,
        title: 'Checkout with confidence',
        description: 'A focused point of sale keeps product lookup, cart, and payment steps close at hand.',
    },
    {
        icon: Package,
        title: 'Know what is in stock',
        description: 'Keep products, inventory movement, and low stock in the same workspace.',
    },
    {
        icon: ChartNoAxesCombined,
        title: 'See how the store is doing',
        description: 'Review sales, shifts, and reports with information tailored to your access.',
    },
];

const salesBars = [34, 51, 42, 68, 48, 76, 57, 88, 61, 73, 48, 66];
</script>

<template>
    <Head title="My POS" />

    <main class="min-h-screen overflow-hidden bg-background text-foreground p-4">
        <div class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[34rem] bg-[radial-gradient(ellipse_at_top,var(--muted),transparent_68%)]" />

        <div class="relative z-10 mx-auto flex min-h-screen w-full max-w-[1440px] flex-col gap-2 px-6 sm:px-10 lg:px-14 xl:px-16">
            <header class="flex h-20 items-center justify-between border-b border-border/80 p-2">
                <Link :href="home()" class="flex items-center gap-3 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="My POS home">
                    <AppLogoIcon />
                    <span class="text-sm font-semibold tracking-tight">My POS</span>
                </Link>

                <div class="flex items-center gap-3">
                    <span class="hidden items-center gap-2 text-xs font-medium text-muted-foreground sm:inline-flex">
                        <span class="size-1.5 rounded-full bg-success" />
                        Your store, in sync
                    </span>
                    <Link
                        :href="entryHref"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-primary-foreground transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                    >
                        {{ entryLabel }}
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>
            </header>

            <section class="grid flex-1 items-center gap-12 py-14 md:py-20 lg:grid-cols-[minmax(0,0.92fr)_minmax(34rem,1.08fr)] lg:gap-16">
                <div class="relative z-10 flex flex-col gap-4 items-start gap-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-border bg-card/80 px-3 py-1.5 text-xs font-medium text-muted-foreground shadow-sm">
                        <Sparkles class="size-3.5 text-foreground" aria-hidden="true" />
                        A calmer way to run your store
                    </div>

                    <div class="space-y-5">
                        <h1 class="max-w-2xl text-4xl font-semibold leading-[1.08] tracking-[-0.04em] sm:text-5xl lg:text-6xl">
                            Your whole store,
                            <span class="text-muted-foreground">working together.</span>
                        </h1>
                        <p class="max-w-xl text-base leading-7 text-muted-foreground sm:text-lg sm:leading-8">
                            Make every checkout, stock update, and shift easier to follow with one simple point of sale workspace.
                        </p>
                    </div>

                    <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                        <Link
                            :href="entryHref"
                            class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-primary px-5 text-sm font-medium text-primary-foreground shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                        >
                            {{ entryLabel }}
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>
                        <a href="#workspace" class="inline-flex h-12 items-center justify-center rounded-lg border border-border bg-card/70 px-5 text-sm font-medium transition hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                            Explore the workspace
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-5 gap-y-2 pt-1 text-xs text-muted-foreground">
                        <span class="inline-flex items-center gap-1.5"><Check class="size-3.5" aria-hidden="true" /> Sales and payments</span>
                        <span class="inline-flex items-center gap-1.5"><Check class="size-3.5" aria-hidden="true" /> Stock and shifts</span>
                        <span class="inline-flex items-center gap-1.5"><Check class="size-3.5" aria-hidden="true" /> Role-aware access</span>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-2xl lg:mx-0 p-4">
                    <div class="absolute -inset-5 rounded-2xl bg-muted/70 blur-2xl" />
                    <div class="relative overflow-hidden rounded-2xl border border-border bg-card shadow-2xl shadow-foreground/5">
                        <div class="flex items-center justify-between border-b border-border px-5 py-4 sm:px-6">
                            <div class="flex items-center gap-3">
                                <AppLogoIcon />
                                <div>
                                    <p class="text-sm font-semibold">Store overview</p>
                                    <p class="mt-0.5 text-xs text-muted-foreground">Today at a glance</p>
                                </div>
                            </div>
                            <span class="rounded-md border border-border bg-muted/60 px-2.5 py-1 text-xs font-medium text-muted-foreground">Live workspace</span>
                        </div>

                        <div class="grid gap-4 p-4 sm:grid-cols-[minmax(0,1.2fr)_minmax(10rem,0.8fr)] sm:p-6">
                            <div class="rounded-xl border border-border bg-background p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs text-muted-foreground">Sales today</p>
                                        <p class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">₱ 24,850.00</p>
                                    </div>
                                    <span class="grid size-9 place-items-center rounded-lg bg-muted text-foreground"><ReceiptText class="size-4" aria-hidden="true" /></span>
                                </div>
                                <div class="mt-7 flex h-28 items-end gap-1.5" aria-hidden="true">
                                    <span v-for="(height, index) in salesBars" :key="index" class="flex-1 rounded-t-sm bg-primary/75" :class="index === 7 ? 'bg-primary' : ''" :style="{ height: `${height}%` }" />
                                </div>
                                <div class="mt-2 flex justify-between text-[10px] text-muted-foreground"><span>9 AM</span><span>12 PM</span><span>3 PM</span><span>6 PM</span></div>
                            </div>

                            <div class="flex flex-col gap-4">
                                <div class="flex-1 rounded-xl border border-border bg-background p-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs text-muted-foreground">Transactions</p>
                                        <span class="grid size-8 place-items-center rounded-lg bg-muted text-foreground"><ShoppingCart class="size-4" aria-hidden="true" /></span>
                                    </div>
                                    <p class="mt-3 text-2xl font-semibold">128</p>
                                    <p class="mt-1 text-xs text-muted-foreground">Completed today</p>
                                </div>
                                <div class="flex-1 rounded-xl border border-border bg-background p-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs text-muted-foreground">Stock status</p>
                                        <span class="grid size-8 place-items-center rounded-lg bg-muted text-foreground"><Package class="size-4" aria-hidden="true" /></span>
                                    </div>
                                    <p class="mt-3 text-2xl font-semibold">All set</p>
                                    <p class="mt-1 text-xs text-muted-foreground">Inventory at a glance</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 rounded-xl border border-border bg-muted/35 p-5 sm:col-span-2 sm:p-6">
                                <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-card text-foreground shadow-sm"><ShieldCheck class="size-5" aria-hidden="true" /></span>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium">The right tools for each role</p>
                                    <p class="mt-1 text-xs leading-5 text-muted-foreground">Cashiers, inventory staff, and managers see the workspace they need.</p>
                                </div>
                                <span class="ml-auto hidden size-2 shrink-0 rounded-full bg-success sm:block" />
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-border bg-muted/20 px-5 py-4 sm:px-6">
                            <div class="flex items-center gap-3">
                                <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-card shadow-sm"><Check class="size-4" aria-hidden="true" /></span>
                                <div>
                                    <p class="text-xs font-semibold">Shift is ready</p>
                                    <p class="mt-0.5 text-[11px] text-muted-foreground">Start the day with confidence</p>
                                </div>
                            </div>
                            <span class="rounded-full bg-success-muted px-2.5 py-1 text-[11px] font-medium text-success">Ready</span>
                        </div>
                    </div>
                </div>
            </section>

            <section id="workspace" class="border-t border-border/80 py-12 sm:py-16">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between p-4">
                    <div class="space-y-2">
                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-muted-foreground">One connected workspace</p>
                        <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">The daily essentials, all in one place.</h2>
                    </div>
                    <p class="max-w-md text-sm leading-6 text-muted-foreground">A clear view for the people who keep your store moving, from the counter to the back office.</p>
                </div>

                <div class="mt-7 grid gap-3 md:grid-cols-3">
                    <article v-for="feature in features" :key="feature.title" class="group rounded-xl border border-border bg-card p-6 transition duration-200 hover:-translate-y-0.5 hover:shadow-md sm:p-7">
                        <span class="grid size-10 place-items-center rounded-lg bg-muted text-foreground transition-colors group-hover:bg-accent"><component :is="feature.icon" class="size-5" aria-hidden="true" /></span>
                        <h3 class="mt-5 font-semibold tracking-tight">{{ feature.title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-muted-foreground">{{ feature.description }}</p>
                    </article>
                </div>
            </section>

            <footer class="flex flex-col gap-3 border-t border-border/80 py-6 text-xs text-muted-foreground sm:flex-row sm:items-center sm:justify-between p-4">
                <span class="inline-flex items-center gap-2"><AppLogoIcon /> <span class="font-medium text-foreground">My POS</span></span>
                <span>One workspace for the work behind every sale.</span>
                <Link :href="entryHref" class="font-medium text-foreground hover:underline">{{ isAuthenticated ? 'Go to dashboard' : 'Sign in' }}</Link>
            </footer>
        </div>
    </main>
</template>
