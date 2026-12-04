<script setup>
import { useInitials } from '@/composables/useInitials';

defineProps({
    user: { type: Object, required: true },
    showEmail: { type: Boolean, default: false },
});

const { getInitials } = useInitials();
</script>

<template>
    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-muted text-xs font-semibold text-foreground">
        {{ getInitials(user.name) }}
    </span>
    <span class="grid min-w-0 flex-1 text-left leading-tight">
        <span class="truncate text-sm font-medium">{{ user.name }}</span>
        <span v-if="showEmail" class="truncate text-xs text-muted-foreground">{{ user.email }}</span>
    </span>
</template>
