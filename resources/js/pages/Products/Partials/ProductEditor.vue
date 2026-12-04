<script setup>
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

defineProps({ form: { type: Object, required: true }, editing: { type: Object, default: null }, categories: Array, units: Array, taxes: Array });
const emit = defineEmits(['save', 'cancel', 'update:field']);
const update = (field, value) => emit('update:field', field, value);
</script>

<template>
        <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="$emit('save')">
            <label class="grid gap-2 text-sm">Name<input :value="form.name" @input="update('name', $event.target.value)" required maxlength="160" class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.name" class="text-xs text-destructive">{{ form.errors.name }}</span></label>
            <label class="grid gap-2 text-sm">Barcode<input :value="form.barcode" @input="update('barcode', $event.target.value)" class="h-11 rounded-md border border-input bg-background px-3" /><span v-if="form.errors.barcode" class="text-xs text-destructive">{{ form.errors.barcode }}</span></label>
            <label class="grid gap-2 text-sm">Price (cents)<input :value="form.price_cents" @input="update('price_cents', Number($event.target.value))" type="number" min="0" required class="h-11 rounded-md border border-input bg-background px-3" /></label>
            <label class="grid gap-2 text-sm">Category<SearchableSelect :model-value="form.category_id" :options="[{ value: null, label: 'No category' }, ...categories.map((item) => ({ value: item.id, label: item.name }))]" placeholder="Select a category" @update:model-value="update('category_id', $event)" /></label>
            <label class="grid gap-2 text-sm">Unit<SearchableSelect :model-value="form.unit_id" :options="[{ value: null, label: 'No unit' }, ...units.map((item) => ({ value: item.id, label: `${item.name} (${item.abbreviation})` }))]" placeholder="Select a unit" @update:model-value="update('unit_id', $event)" /></label>
            <label class="grid gap-2 text-sm">Tax<SearchableSelect :model-value="form.tax_id" :options="[{ value: null, label: 'No tax' }, ...taxes.map((item) => ({ value: item.id, label: item.name }))]" placeholder="Select tax" @update:model-value="update('tax_id', $event)" /></label>
            <label class="grid gap-2 text-sm">Stock<input :value="form.stock" @input="update('stock', Number($event.target.value))" type="number" min="0" step="0.001" class="h-11 rounded-md border border-input bg-background px-3" /></label>
            <label class="flex items-center gap-3 pt-7 text-sm"><input :checked="form.track_stock" @change="update('track_stock', $event.target.checked)" type="checkbox" class="size-4 accent-primary" />Track stock</label>
            <div class="flex justify-end gap-2 border-t border-border pt-4 sm:col-span-2"><button type="button" class="h-11 rounded-md border border-border px-4 text-sm" :disabled="form.processing" @click="$emit('cancel')">Cancel</button><button class="h-11 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground disabled:opacity-50" :disabled="form.processing">{{ form.processing ? 'Saving…' : (editing ? 'Save changes' : 'Create product') }}</button></div>
        </form>
</template>
