<script setup>
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

defineProps({ selected: { type: Object, default: null }, form: { type: Object, required: true }, editing: { type: Object, default: null } });
const emit = defineEmits(['save', 'cancel', 'update:field']);
const update = (field, value) => emit('update:field', field, value);
</script>

<template>
    <form v-if="selected?.canManage" class="grid gap-4 sm:grid-cols-2" @submit.prevent="$emit('save')">
            <label v-for="(definition, key) in selected.fields" :key="key" class="grid gap-2 text-sm" :class="definition.type === 'checkbox' ? 'flex items-center gap-3 pt-7' : ''">
                <span v-if="definition.type !== 'checkbox'" class="font-medium">{{ definition.label }}</span>
                <input v-if="definition.type === 'checkbox'" :checked="form[key]" @change="update(key, $event.target.checked)" type="checkbox" class="size-4 accent-primary" />
                <SearchableSelect v-else-if="definition.type === 'select'" :model-value="form[key] || ''" :options="definition.options.map((option) => ({ value: option, label: option.replaceAll('_', ' ') }))" :placeholder="`Select ${definition.label.toLowerCase()}`" :search-placeholder="`Search ${definition.label.toLowerCase()}...`" @update:model-value="update(key, $event)" />
                <input v-else :value="form[key]" @input="update(key, definition.type === 'number' ? Number($event.target.value) : $event.target.value)" :type="definition.type === 'number' ? 'number' : 'text'" class="h-11 rounded-md border border-input bg-background px-3" :required="definition.rules?.includes('required')" />
                <span v-if="definition.type === 'checkbox'">{{ definition.label }}</span><span v-if="form.errors[key]" class="text-xs text-destructive">{{ form.errors[key] }}</span>
            </label>
        <div class="flex justify-end gap-2 border-t border-border pt-4 sm:col-span-2"><button type="button" class="h-11 rounded-md border border-border px-4 text-sm" :disabled="form.processing" @click="$emit('cancel')">Cancel</button><button type="submit" class="h-11 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground disabled:opacity-50" :disabled="form.processing">{{ form.processing ? 'Saving…' : (editing ? 'Save changes' : 'Create record') }}</button></div>
    </form>
</template>
