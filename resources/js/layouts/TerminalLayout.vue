<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CircleDot, Store, Wifi, WifiOff } from '@lucide/vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { useInitials } from '@/composables/useInitials';
import Button from '@/components/ui/button/Button.vue';
import { router } from '@inertiajs/vue3';
import { dashboard } from '@/routes/app';

defineProps({
    storeName: { type: String, default: 'Store name' },
    shiftLabel: { type: String, default: 'No active shift' },
});

const page = usePage();
const isOnline = ref(typeof navigator === 'undefined' ? true : navigator.onLine);
const user = computed(() => page.props.auth?.user);
const { getInitials } = useInitials();

function updateConnection() {
    isOnline.value = navigator.onLine;
}

onMounted(() => {
    window.addEventListener('online', updateConnection);
    window.addEventListener('offline', updateConnection);
});

onBeforeUnmount(() => {
    window.removeEventListener('online', updateConnection);
    window.removeEventListener('offline', updateConnection);
});
</script>

<template>
    <div class="min-h-svh bg-background text-foreground">
        <a href="#terminal-main" class="sr-only z-[100] rounded-md bg-primary px-4 py-3 text-primary-foreground focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
            Skip to terminal
        </a>
        <header class="sticky top-0 z-30 flex min-h-16 items-center justify-between gap-4 border-b border-border bg-card px-4 md:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <div class="hidden items-center gap-2 text-sm font-semibold sm:flex"><AppLogoIcon class="size-7" /><span>My POS</span></div>
                <span class="hidden h-8 border-l border-border sm:block" aria-hidden="true" />
                <div class="flex min-w-0 items-center gap-2">
                    <Store class="size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                    <span class="truncate text-sm font-medium">{{ storeName }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2 md:gap-4">
                <div class="hidden items-center gap-2 text-sm sm:flex" aria-label="Shift status">
                    <CircleDot class="size-4 text-muted-foreground" aria-hidden="true" />
                    <span>{{ shiftLabel }}</span>
                </div>
                <div class="flex items-center gap-1.5 text-sm" :class="isOnline ? 'text-success' : 'text-warning'" :aria-label="isOnline ? 'Connection online' : 'Connection offline'" role="status">
                    <Wifi v-if="isOnline" class="size-4" aria-hidden="true" />
                    <WifiOff v-else class="size-4" aria-hidden="true" />
                    <span class="hidden sm:inline">{{ isOnline ? 'Online' : 'Offline' }}</span>
                </div>
                <div class="hidden h-8 border-l border-border md:block" aria-hidden="true" />
                <div class="flex items-center gap-2">
                    <span class="grid size-9 place-items-center rounded-full bg-muted text-xs font-semibold" aria-hidden="true">{{ user ? getInitials(user.name) : '—' }}</span>
                    <span class="hidden max-w-36 truncate text-sm font-medium md:inline">{{ user?.name ?? 'No cashier signed in' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <Button @click="router.visit(dashboard.url())">
                        Close
                    </Button>
                </div>
            </div>
        </header>
        <main id="terminal-main" tabindex="-1" class="min-w-0 outline-none">
            <slot />
        </main>
    </div>
</template>
