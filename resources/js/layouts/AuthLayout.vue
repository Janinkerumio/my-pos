<script setup>
import { Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

defineProps({
    title: { type: String, default: 'Welcome back' },
    description: { type: String, default: 'Sign in to continue.' },
});
</script>

<template>
    <main class="flex min-h-svh flex-col items-center justify-center bg-background px-6 py-10">
        <div class="w-full max-w-sm space-y-8">
            <header class="flex flex-col items-center gap-5 text-center">
                <Link :href="home()" aria-label="My POS home"><AppLogoIcon /></Link>
                <div class="space-y-2">
                    <h1 class="text-xl font-semibold">{{ title }}</h1>
                    <p class="text-sm text-muted-foreground">{{ description }}</p>
                </div>
            </header>
            <slot />
        </div>
    </main>
</template>
