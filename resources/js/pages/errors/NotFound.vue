<script setup>
import { Head } from '@inertiajs/vue3';
import { SearchX } from '@lucide/vue';
import Button from '@/components/ui/button/Button.vue';
import { dashboard } from '@/routes/app';
</script>

<template>
    <Head title="Page not found" />
    <main class="grid min-h-svh place-items-center p-6">
        <section class="w-full max-w-md space-y-5 text-center">
            <div class="mx-auto grid size-14 place-items-center rounded-lg bg-muted text-muted-foreground"><SearchX class="size-7" aria-hidden="true" /></div>
            <p class="font-mono text-sm text-muted-foreground">404</p>
            <h1 class="text-2xl font-semibold tracking-tight">We could not find that page</h1>
            <p class="text-sm leading-relaxed text-muted-foreground">The address may have changed or the page may no longer exist.</p>
            <Button as="a" :href="dashboard.url()">Return home</Button>
        </section>
    </main>
</template>
