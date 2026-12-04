<script setup>
import Money from '@/components/pos/Money.vue';
import ListPagination from '@/components/ListPagination.vue';

defineProps({
    title: { type: String, required: true },
    description: { type: String, required: true },
    paginator: { type: Object, required: true },
    columns: { type: Array, required: true },
    emptyMessage: { type: String, required: true },
});

const formatDate = (value, time = false) => value
    ? new Intl.DateTimeFormat('en-PH', time
        ? { dateStyle: 'medium', timeStyle: 'short' }
        : { dateStyle: 'medium' }).format(new Date(value))
    : '—';
const formatValue = (value, type) => {
    if (value === null || value === undefined || value === '') return '—';
    if (type === 'quantity') return Number(value).toLocaleString(undefined, { maximumFractionDigits: 3 });
    if (type === 'date') return formatDate(value);
    if (type === 'datetime') return formatDate(value, true);
    if (type === 'humanize') return String(value).replaceAll('_', ' ');
    return value;
};
</script>

<template>
    <section class="overflow-hidden rounded-xl border border-border bg-card">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4">
            <div><h2 class="font-semibold">{{ title }}</h2><p class="mt-1 text-sm text-muted-foreground">{{ description }}</p></div>
            <span class="text-sm text-muted-foreground">{{ paginator.total.toLocaleString() }} rows</span>
        </header>
        <div v-if="paginator.data.length" class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="border-b border-border bg-muted/40 text-xs text-muted-foreground"><tr><th v-for="column in columns" :key="column.key" class="px-5 py-3 font-medium" :class="column.align === 'right' ? 'text-right' : ''">{{ column.label }}</th></tr></thead>
                <tbody class="divide-y divide-border">
                    <tr v-for="row in paginator.data" :key="row.id" class="align-top">
                        <td v-for="column in columns" :key="column.key" class="px-5 py-3" :class="column.align === 'right' ? 'text-right tabular-nums' : ''">
                            <Money v-if="column.type === 'money' && row[column.key] !== null && row[column.key] !== undefined" :cents="Number(row[column.key])" />
                            <span v-else :class="column.type === 'status' ? 'inline-flex rounded-full bg-muted px-2.5 py-1 text-xs font-medium capitalize' : ''">{{ column.type === 'status' ? formatValue(row[column.key], 'humanize') : formatValue(row[column.key], column.type) }}</span>
                            <span v-if="column.secondary && row[column.secondary]" class="mt-1 block text-xs text-muted-foreground">{{ row[column.secondary] }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p v-else class="px-5 py-10 text-center text-sm text-muted-foreground">{{ emptyMessage }}</p>
        <ListPagination :paginator="paginator" :label="title" />
    </section>
</template>
