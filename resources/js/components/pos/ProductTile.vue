<script setup>
import { Plus } from '@lucide/vue';
import Money from '@/components/pos/Money.vue';

defineProps({ product: { type: Object, required: true } });
defineEmits(['select']);
</script>

<template>
    <button type="button" @click="$emit('select', product)" class="flex min-h-28 flex-col justify-between rounded-lg border border-border bg-card p-4 text-left transition-colors hover:bg-muted active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
        <span class="font-medium leading-snug">{{ product.name }}</span>
        <span class="mt-3 flex items-end justify-between gap-2"><Money class="text-lg font-semibold" :cents="product.price_cents" /><Plus class="size-4 text-muted-foreground" /></span>
        <span class="mt-1 text-xs text-muted-foreground">{{ product.category?.name ?? product.barcode ?? ' ' }}</span>
    </button>
</template>
