<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { DropdownMenuContent, DropdownMenuItem, DropdownMenuPortal, DropdownMenuRoot, DropdownMenuSeparator, DropdownMenuTrigger } from 'reka-ui';
import { ChevronUp, LogOut, Settings } from '@lucide/vue';
import UserInfo from '@/components/UserInfo.vue';
import { logout } from '@/routes';
import { index as settingsIndex } from '@/routes/settings';

const page = usePage();
const user = computed(() => page.props.auth?.user);
</script>

<template>
    <DropdownMenuRoot v-if="user">
        <DropdownMenuTrigger class="flex h-12 w-full items-center gap-2 rounded-md px-1.5 text-left outline-none hover:bg-sidebar-accent focus-visible:ring-2 focus-visible:ring-ring">
            <UserInfo :user="user" />
            <ChevronUp class="size-4 shrink-0 text-muted-foreground transition data-[state=open]:rotate-180" />
        </DropdownMenuTrigger>
        <DropdownMenuPortal>
            <DropdownMenuContent side="top" align="start" :side-offset="8" class="z-50 w-64 rounded-lg border border-border bg-popover p-1 text-popover-foreground shadow-lg outline-none">
                <div class="px-2 py-2"><UserInfo :user="user" :show-email="true" /></div>
                <DropdownMenuSeparator class="my-1 h-px bg-border" />
                <DropdownMenuItem as-child class="cursor-pointer rounded-md outline-none focus:bg-accent">
                    <Link :href="settingsIndex()" class="flex min-h-11 items-center gap-2 px-2 text-sm"><Settings class="size-4" /> Settings</Link>
                </DropdownMenuItem>
                <DropdownMenuItem as-child class="cursor-pointer rounded-md outline-none focus:bg-accent">
                    <Link :href="logout()" method="post" as="button" class="flex min-h-11 w-full items-center gap-2 px-2 text-left text-sm" data-test="logout-button"><LogOut class="size-4" /> Log out</Link>
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenuPortal>
    </DropdownMenuRoot>
    <div v-else class="px-2 py-2 text-sm text-muted-foreground">No signed-in user</div>
</template>
