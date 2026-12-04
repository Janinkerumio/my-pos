<script setup>
import { Link } from '@inertiajs/vue3';
import { LogOut, Settings } from '@lucide/vue';
import UserInfo from '@/components/UserInfo.vue';
import { logout } from '@/routes';
import { index as settingsIndex } from '@/routes/settings';

defineProps({ user: { type: Object, required: true } });
</script>

<template>
    <div class="grid gap-1 p-2">
        <div class="flex items-center gap-2 rounded-md px-2 py-2">
            <UserInfo :user="user" :show-email="true" />
        </div>
        <div class="my-1 h-px bg-border" />
        <Link :href="settingsIndex()" class="flex h-9 items-center gap-2 rounded-md px-2 text-sm hover:bg-accent">
            <Settings class="size-4" /> Settings
        </Link>
        <Link :href="logout()" method="post" as="button" class="flex h-9 items-center gap-2 rounded-md px-2 text-left text-sm hover:bg-accent" data-test="logout-button">
            <LogOut class="size-4" /> Log out
        </Link>
    </div>
</template>
