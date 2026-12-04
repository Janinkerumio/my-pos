<script setup>
defineProps({ items: { type: Array, default: () => [] } });
</script>

<template>
    <div class="flex flex-col gap-1">
        <a v-for="item in items" :key="item.title" :href="item.href" target="_blank" rel="noopener noreferrer" class="flex h-9 items-center gap-3 rounded-md px-2 text-sm text-sidebar-foreground/70 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
            <component :is="item.icon" class="size-4" />
            <span>{{ item.title }}</span>
        </a>
    </div>
</template>
