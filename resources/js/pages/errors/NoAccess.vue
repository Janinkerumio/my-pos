<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes/app';
</script>

<template>
    <Head title="No access" />
    <main class="grid min-h-svh place-items-center bg-background p-6 text-center">
        <div class="max-w-md space-y-3">
            <p class="text-sm font-semibold uppercase tracking-widest text-muted-foreground">No access</p>
            <h1 class="text-2xl font-semibold">No modules are assigned to this account.</h1>
            <p class="text-sm text-muted-foreground">Ask an administrator to assign a role or permission.</p>
            <Link :href="dashboard.url()" class="inline-flex h-11 items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground">Return home</Link>
        </div>
    </main>
</template>
