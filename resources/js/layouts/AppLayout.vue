<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import { dashboard } from '@/routes/app';
import { index as settingsIndex } from '@/routes/settings';

const props = defineProps({ breadcrumbs: { type: Array, default: undefined } });
const page = usePage();

const breadcrumbs = computed(() => {
    if (props.breadcrumbs) return props.breadcrumbs;

    const component = page.component ?? '';
    if (component === 'Dashboard') return [{ title: 'Dashboard', href: dashboard() }];
    if (component.startsWith('settings/')) {
        if (component.endsWith('Main')) return [{ title: 'Settings' }];
        const title = component.endsWith('Profile') ? 'Profile'
            : component.endsWith('Store') ? 'Store profile'
            : component.endsWith('Security') ? 'Password'
                : 'Appearance';
        return [{ title: 'Settings', href: settingsIndex() }, { title }];
    }
    return [];
});
</script>

<template>
    <AppSidebarLayout :breadcrumbs="breadcrumbs">
        <slot />
    </AppSidebarLayout>
</template>
