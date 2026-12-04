<script setup>
import { computed, nextTick, ref, watch } from 'vue';
import { Check, ChevronDown, Search } from '@lucide/vue';
import { Popover, PopoverContent, PopoverPortal, PopoverTrigger } from '@/components/ui/popover';

defineOptions({ inheritAttrs: false });

const props = defineProps({
    modelValue: { type: [String, Number, null], default: '' },
    options: { type: Array, default: () => [] },
    placeholder: { type: String, default: 'Select an option' },
    searchPlaceholder: { type: String, default: 'Search options…' },
    emptyMessage: { type: String, default: 'No matching options.' },
    disabled: { type: Boolean, default: false },
    buttonClass: { type: String, default: '' },
    contentClass: { type: String, default: '' },
});
const emit = defineEmits(['update:modelValue', 'change']);
const open = ref(false);
const search = ref('');
const searchInput = ref(null);
const normalizedOptions = computed(() => props.options.map((option) => {
    if (typeof option !== 'object' || option === null) return { value: option, label: String(option) };
    return { value: option.value, label: String(option.label ?? option.value ?? '') };
}));
const selected = computed(() => normalizedOptions.value.find((option) => option.value === props.modelValue));
const filteredOptions = computed(() => {
    const query = search.value.trim().toLocaleLowerCase();
    return query ? normalizedOptions.value.filter((option) => option.label.toLocaleLowerCase().includes(query)) : normalizedOptions.value;
});

watch(open, async (isOpen) => {
    if (isOpen) {
        search.value = '';
        await nextTick();
        searchInput.value?.focus();
    }
});

function select(option) {
    emit('update:modelValue', option.value);
    emit('change', option.value);
    open.value = false;
}
</script>

<template>
    <Popover v-model:open="open">
        <PopoverTrigger as-child>
            <button
                type="button"
                v-bind="$attrs"
                role="combobox"
                :aria-expanded="open"
                :disabled="disabled"
                :class="['flex h-11 w-full items-center justify-between gap-3 rounded-md border border-input bg-background px-3 text-left text-sm text-foreground outline-none transition-colors focus-visible:ring-2 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50', buttonClass]"
            >
                <span class="min-w-0 truncate" :class="selected ? '' : 'text-muted-foreground'">{{ selected?.label ?? placeholder }}</span>
                <ChevronDown class="size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
            </button>
        </PopoverTrigger>
        <PopoverPortal>
            <PopoverContent align="start" :class="['z-[60] w-[var(--reka-popper-anchor-width)] min-w-56 overflow-hidden p-0', contentClass]">
                <div class="flex h-11 items-center gap-2 border-b border-border px-3">
                    <Search class="size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                    <input ref="searchInput" v-model="search" type="search" :placeholder="searchPlaceholder" class="h-full min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-muted-foreground" />
                </div>
                <div role="listbox" class="max-h-64 overflow-y-auto p-1">
                    <p v-if="!filteredOptions.length" class="px-3 py-6 text-center text-sm text-muted-foreground">{{ emptyMessage }}</p>
                    <button
                        v-for="option in filteredOptions"
                        :key="String(option.value)"
                        type="button"
                        role="option"
                        :aria-selected="option.value === modelValue"
                        class="flex min-h-10 w-full items-center gap-2 rounded-md px-3 text-left text-sm outline-none hover:bg-accent hover:text-accent-foreground focus-visible:bg-accent focus-visible:text-accent-foreground"
                        @click="select(option)"
                    >
                        <span class="min-w-0 flex-1 truncate">{{ option.label }}</span>
                        <Check v-if="option.value === modelValue" class="size-4 shrink-0 text-primary" aria-hidden="true" />
                    </button>
                </div>
            </PopoverContent>
        </PopoverPortal>
    </Popover>
</template>
