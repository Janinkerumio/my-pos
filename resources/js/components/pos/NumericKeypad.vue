<script setup>
import { Delete } from '@lucide/vue';
import Money from '@/components/pos/Money.vue';

defineProps({
    quickAmounts: { type: Array, default: () => [] },
    disabled: Boolean,
});
const emit = defineEmits(['press', 'backspace', 'clear', 'quick']);
const keys = ['7', '8', '9', '4', '5', '6', '1', '2', '3', '.', '0', '00'];
const keyClass = 'grid min-h-14 place-items-center rounded-md border border-border bg-background text-xl font-medium tabular-nums transition-colors hover:bg-muted active:scale-[0.98] active:bg-accent disabled:opacity-40';
</script>

<template>
    <div role="group" aria-label="Numeric keypad" class="flex select-none flex-col gap-2" @mousedown.prevent>
        <div v-if="quickAmounts.length" class="grid auto-cols-fr grid-flow-col gap-2">
            <button v-for="quick in quickAmounts" :key="quick.cents" type="button" tabindex="-1" :disabled="disabled" @click="emit('quick', quick.cents)" class="min-h-11 rounded-md bg-secondary px-2 text-sm font-medium tabular-nums text-secondary-foreground transition-colors hover:bg-accent active:scale-[0.98] disabled:opacity-40">
                <template v-if="quick.label">{{ quick.label }}</template>
                <Money v-else :cents="quick.cents" />
            </button>
        </div>
        <div class="grid grid-cols-3 gap-2">
            <button v-for="key in keys" :key="key" type="button" tabindex="-1" :disabled="disabled" @click="emit('press', key)" :class="keyClass" :aria-label="key === '.' ? 'Decimal point' : key === '00' ? 'Double zero' : key">{{ key }}</button>
            <button type="button" tabindex="-1" :disabled="disabled" @click="emit('clear')" :class="[keyClass, 'text-sm text-muted-foreground']">Clear</button>
            <button type="button" tabindex="-1" :disabled="disabled" @click="emit('backspace')" :class="[keyClass, 'col-span-2 text-muted-foreground']" aria-label="Backspace"><Delete class="size-6" /></button>
        </div>
    </div>
</template>
