<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { UserRound, LockKeyhole, Monitor, Store } from '@lucide/vue';
import { edit as profileEdit } from '@/routes/profile';
import { edit as securityEdit } from '@/routes/security';
import { edit as appearanceEdit } from '@/routes/appearance';
import { edit as storeProfileEdit } from '@/routes/store-profile';
import AccountSummary from '@/pages/settings/Partials/AccountSummary.vue';
import SettingsHeader from '@/pages/settings/Partials/SettingsHeader.vue';
import SettingsOptions from '@/pages/settings/Partials/SettingsOptions.vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Settings' }] } });

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
const sections = computed(() => [
    {
        title: 'Profile',
        description: 'Update the name and email address associated with your account.',
        href: profileEdit(),
        icon: UserRound,
    },
    {
        title: 'Password',
        description: 'Change your account password and keep your access secure.',
        href: securityEdit(),
        icon: LockKeyhole,
    },
    {
        title: 'Appearance',
        description: 'Choose the theme used on this device.',
        href: appearanceEdit(),
        icon: Monitor,
    },
    ...(user.value?.isSuperAdmin || user.value?.permissions?.includes('settings.store-profile') ? [{
        title: 'Store profile',
        description: 'Edit the store information shown on printed receipts.',
        href: storeProfileEdit(),
        icon: Store,
    }] : []),
]);
</script>

<template>
    <Head title="Settings" />

    <main class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-8 p-4 md:p-8">
        <SettingsHeader />
        <AccountSummary v-if="user" :user="user" />
        <SettingsOptions :sections="sections" />
    </main>
</template>
