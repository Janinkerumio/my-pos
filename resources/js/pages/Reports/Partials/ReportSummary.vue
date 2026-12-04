<script setup>
import Money from '@/components/pos/Money.vue';

defineProps({ items: { type: Array, required: true } });

const formatQuantity = (value) => Number(value).toLocaleString(undefined, { maximumFractionDigits: 3 });
const formatNumber = (value) => Number(value).toLocaleString();
</script>

<template>
    <section aria-label="Report summary" class="grid gap-3 grid-cols-2 md:grid-cols-4 xl:grid-cols-6">
        <article v-for="item in items" :key="item.label" class="rounded-xl border border-border bg-card p-4">
            <p class="text-xs font-medium text-muted-foreground">{{ item.label }}</p>
            <p class="mt-2 text-lg font-semibold tabular-nums">
                <Money v-if="item.format === 'money'" :cents="item.value" />
                <span v-else-if="item.format === 'quantity'">{{ formatQuantity(item.value) }}</span>
                <span v-else>{{ formatNumber(item.value) }}</span>
            </p>
        </article>
    </section>
</template>
