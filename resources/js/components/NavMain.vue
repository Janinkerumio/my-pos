<script setup>
import { computed, ref, watch } from 'vue';
import { ChevronDown } from '@lucide/vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    groups: { type: Array, required: true },
    isCurrent: { type: Function, required: true },
    collapsed: { type: Boolean, default: false },
});

const emit = defineEmits(['navigate']);
const openGroup = ref(null);
const items = computed(() => props.groups.flatMap((group) => group.items));

watch(
    () => props.groups.map((group) => ({ key: group.key, active: group.items.some((item) => props.isCurrent(item.href)) })),
    (groups) => {
        const activeGroup = groups.find((group) => group.active);
        if (activeGroup) openGroup.value = activeGroup.key;
        else if (!groups.some((group) => group.key === openGroup.value)) openGroup.value = groups[0]?.key ?? null;
    },
    { immediate: true },
);

function toggleGroup(key) {
    openGroup.value = openGroup.value === key ? null : key;
}
</script>

<template>
    <div v-if="collapsed" class="space-y-1">
        <Link
            v-for="item in items"
            :key="item.title"
            :href="item.href"
            :title="item.title"
            :aria-current="isCurrent(item.href) ? 'page' : undefined"
            class="group flex min-h-11 items-center justify-center rounded-md text-sidebar-foreground/80 transition hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sidebar-ring"
            :class="isCurrent(item.href) ? 'bg-sidebar-accent font-medium text-sidebar-accent-foreground' : ''"
            @click="emit('navigate')"
        >
            <component :is="item.icon" class="size-4 shrink-0" />
            <span class="sr-only">{{ item.title }}</span>
        </Link>
    </div>

    <div v-else class="space-y-2">
        <section v-for="group in groups" :key="group.key" class="space-y-1">
            <h2>
                <button
                    type="button"
                    class="flex min-h-10 w-full items-center gap-3 rounded-md px-2 text-left text-xs font-semibold uppercase tracking-wider text-sidebar-foreground/60 transition hover:bg-sidebar-accent/70 hover:text-sidebar-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sidebar-ring"
                    :aria-expanded="openGroup === group.key"
                    :aria-controls="`sidebar-group-${group.key}`"
                    @click="toggleGroup(group.key)"
                >
                    <component :is="group.icon" class="size-4 shrink-0" aria-hidden="true" />
                    <span class="flex-1">{{ group.title }}</span>
                    <ChevronDown class="size-4 shrink-0 transition-transform duration-200" :class="openGroup === group.key ? 'rotate-180' : ''" aria-hidden="true" />
                </button>
            </h2>
            <Transition name="sidebar-accordion">
                <div v-if="openGroup === group.key" :id="`sidebar-group-${group.key}`" class="ml-4 space-y-1 overflow-hidden border-l border-sidebar-border/80 pl-2">
                    <Link
                        v-for="item in group.items"
                        :key="item.title"
                        :href="item.href"
                        :aria-current="isCurrent(item.href) ? 'page' : undefined"
                        class="group flex min-h-10 items-center gap-3 rounded-md px-2 text-sm text-sidebar-foreground/80 transition hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sidebar-ring"
                        :class="isCurrent(item.href) ? 'bg-sidebar-accent font-medium text-sidebar-accent-foreground' : ''"
                        @click="emit('navigate')"
                    >
                        <component :is="item.icon" class="size-4 shrink-0" aria-hidden="true" />
                        <span class="truncate">{{ item.title }}</span>
                    </Link>
                </div>
            </Transition>
        </section>
    </div>
</template>

<style scoped>
.sidebar-accordion-enter-active,
.sidebar-accordion-leave-active {
    transition: opacity 150ms ease, transform 150ms ease;
    transform-origin: top;
}

.sidebar-accordion-enter-from,
.sidebar-accordion-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}

@media (prefers-reduced-motion: reduce) {
    .sidebar-accordion-enter-active,
    .sidebar-accordion-leave-active {
        transition: none;
    }
}
</style>
