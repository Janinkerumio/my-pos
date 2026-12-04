<script setup>
import { Head } from '@inertiajs/vue3';
import { ArrowLeft, ShieldX } from '@lucide/vue';
import Button from '@/components/ui/button/Button.vue';
import { dashboard } from '@/routes/app';
</script>

<template>
    <Head title="Access denied" />
    <main class="grid min-h-svh place-items-center p-6">
        <section class="w-full max-w-md space-y-5 text-center">
            <div class="mx-auto grid size-14 place-items-center rounded-lg bg-muted text-muted-foreground"><ShieldX class="size-7" aria-hidden="true" /></div>
            <p class="font-mono text-sm text-muted-foreground">403</p>
            <h1 class="text-2xl font-semibold tracking-tight">You do not have access to this page</h1>
            <p class="text-sm leading-relaxed text-muted-foreground">Ask an administrator if you need access to this area.</p>
            <Button as="a" :href="dashboard.url()" variant="outline"><ArrowLeft class="size-4" /> Return home</Button>
        </section>
    </main>
</template>
