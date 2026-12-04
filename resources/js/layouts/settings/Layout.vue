<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { edit as profileEdit } from '@/routes/profile';
import { edit as securityEdit } from '@/routes/security';
import { edit as appearanceEdit } from '@/routes/appearance';

const page = usePage();
const links = [
    { label: 'Profile', href: profileEdit() },
    { label: 'Password', href: securityEdit() },
    { label: 'Appearance', href: appearanceEdit() },
];
const currentPath = computed(() => new URL(page.url, window.location.origin).pathname);
</script>

<template>
    <div class="flex flex-1 flex-col gap-8 p-4 md:p-8">
        <header class="space-y-1">
            <h1 class="text-2xl font-semibold tracking-tight">Settings</h1>
            <p class="text-sm text-muted-foreground">Manage your profile, password, and appearance.</p>
        </header>
        <div class="grid gap-8 lg:grid-cols-[13rem_minmax(0,1fr)]">
            <nav aria-label="Settings" class="flex gap-2 overflow-x-auto lg:flex-col">
                <Link
                    v-for="item in links"
                    :key="item.label"
                    :href="item.href"
                    class="min-h-11 rounded-md px-3 py-2 text-sm transition hover:bg-accent"
                    :class="currentPath === new URL(item.href.url, window.location.origin).pathname ? 'bg-accent font-medium' : 'text-muted-foreground'"
                >
                    {{ item.label }}
                </Link>
            </nav>
            <section class="min-w-0 max-w-3xl p-8">
                <slot />
            </section>
        </div>
    </div>
</template>
