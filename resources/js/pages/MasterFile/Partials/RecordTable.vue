<script setup>
import ListPagination from '@/components/ListPagination.vue';

defineProps({ selected: { type: Object, default: null }, columns: { type: Array, default: () => [] } });
defineEmits(['edit', 'deactivate']);
</script>

<template>
    <section v-if="selected" class="min-w-0 overflow-hidden rounded-lg border border-border bg-card">
        <div class="flex items-center justify-between border-b border-border px-4 py-4"><div><h2 class="font-semibold">{{ selected.label }}</h2><p class="mt-1 text-sm text-muted-foreground">Records used by historical transactions should be deactivated instead of deleted.</p></div></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-muted/50 text-xs uppercase tracking-wide text-muted-foreground"><tr><th v-for="field in columns" :key="field" class="px-4 py-3 font-medium">{{ field.replaceAll('_', ' ') }}</th><th class="px-4 py-3 font-medium">Actions</th></tr></thead>
            <tbody class="divide-y divide-border"><tr v-for="record in selected.records.data" :key="record.id" :class="record.is_active === false ? 'text-muted-foreground opacity-60' : ''"><td v-for="field in columns" :key="field" class="px-4 py-3">{{ typeof record[field] === 'boolean' ? (record[field] ? 'Yes' : 'No') : (record[field] ?? '—') }}</td><td class="space-x-3 whitespace-nowrap px-4 py-3"><template v-if="selected.canManage"><button class="text-primary hover:underline" type="button" @click="$emit('edit', record)">Edit</button><button v-if="record.is_active" class="text-destructive hover:underline" type="button" @click="$emit('deactivate', record)">Deactivate</button></template><span v-if="record.is_system" class="text-xs text-muted-foreground">System record</span></td></tr><tr v-if="selected.records.data.length === 0"><td colspan="12" class="px-4 py-10 text-center text-muted-foreground">No records yet.</td></tr></tbody>
        </table></div>
        <ListPagination :paginator="selected.records" :label="selected.label" />
    </section>
</template>
