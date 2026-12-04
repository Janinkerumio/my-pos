<script setup>
import { computed, ref } from 'vue';
import { ComboboxContent, ComboboxEmpty, ComboboxInput, ComboboxItem, ComboboxRoot, ComboboxViewport } from 'reka-ui';
import { Check, Search } from '@lucide/vue';
import { cn } from '@/lib/utils';

defineOptions({ inheritAttrs: false });
const props = defineProps({
    items: { type: Array, default: () => [] },
    modelValue: { type: [String, Number], default: undefined },
    placeholder: { type: String, default: 'Search…' },
    emptyMessage: { type: String, default: 'No results found.' },
    class: { type: String, default: '' },
});
const emit = defineEmits(['update:modelValue', 'select']);
const searchTerm = ref('');
const filteredItems = computed(() => {
    const query = searchTerm.value.trim().toLocaleLowerCase();
    return query ? props.items.filter((item) => String(item.label).toLocaleLowerCase().includes(query)) : props.items;
});

function select(value) {
    emit('update:modelValue', value);
    const item = props.items.find((option) => option.value === value);
    if (item) emit('select', item);
}
</script>

<template>
    <ComboboxRoot
        v-bind="$attrs"
        :model-value="modelValue"
        :open-on-focus="true"
        :class="cn('w-full overflow-hidden rounded-lg border border-border bg-popover text-popover-foreground', $props.class)"
        @update:model-value="select"
    >
        <div class="flex h-12 items-center gap-2 border-b border-border px-3">
            <Search class="size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
            <ComboboxInput v-model="searchTerm" :placeholder="placeholder" class="h-full min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-muted-foreground" />
            <kbd class="hidden rounded border border-border px-1.5 py-0.5 font-mono text-[10px] text-muted-foreground sm:inline">ESC</kbd>
        </div>
        <ComboboxContent class="outline-none">
            <ComboboxViewport class="max-h-72 overflow-y-auto p-1">
                <ComboboxEmpty class="px-3 py-8 text-center text-sm text-muted-foreground">{{ emptyMessage }}</ComboboxEmpty>
                <ComboboxItem
                    v-for="item in filteredItems"
                    :key="item.value"
                    :value="item.value"
                    :text-value="item.label"
                    class="flex min-h-10 cursor-default items-center gap-2 rounded-md px-3 text-sm outline-none data-[highlighted]:bg-accent data-[highlighted]:text-accent-foreground"
                >
                    <span class="min-w-0 flex-1 truncate">{{ item.label }}</span>
                    <Check v-if="modelValue === item.value" class="size-4 text-primary" aria-hidden="true" />
                </ComboboxItem>
            </ComboboxViewport>
        </ComboboxContent>
    </ComboboxRoot>
</template>
