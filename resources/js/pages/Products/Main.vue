<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { products as productsIndex } from '@/routes/app';
import { useProductEditor } from '@/composables/useProductEditor';
import CenterModal from '@/components/ui/CenterModal.vue';
import ProductEditor from '@/pages/Products/Partials/ProductEditor.vue';
import ProductTable from '@/pages/Products/Partials/ProductTable.vue';

const props = defineProps({ products: { type: Object, required: true }, categories: Array, units: Array, taxes: Array, canManage: Boolean, filters: Object });
const searchTerm = ref(props.filters?.search ?? '');
const { editing, form, reset, edit, submit, deactivate } = useProductEditor();
const updateFormField = (field, value) => { form[field] = value; };
const editorOpen = ref(false);
const openCreate = () => { reset(); editorOpen.value = true; };
const openEdit = (product) => { edit(product); editorOpen.value = true; };
const closeEditor = () => {
    if (form.processing) return;
    editorOpen.value = false;
    reset();
};
const save = () => submit(() => { editorOpen.value = false; });
const searchProducts = () => router.get(productsIndex().url, { search: searchTerm.value.trim() || undefined }, { preserveState: true, preserveScroll: true, replace: true });
</script>

<template>
    <Head title="Products" />
    <main class="mx-auto flex w-full max-w-[1440px] flex-col gap-6 p-4 md:p-8">
        <header class="space-y-1"><p class="text-sm text-muted-foreground">Catalog</p><h1 class="text-2xl font-semibold tracking-tight">Products</h1><p class="text-sm text-muted-foreground">Prices are stored as integer cents.</p></header>
        <form class="flex flex-wrap gap-3" role="search" @submit.prevent="searchProducts">
            <input v-model="searchTerm" type="search" maxlength="100" placeholder="Search products or barcode" aria-label="Search products" class="h-11 min-w-56 flex-1 rounded-md border border-input bg-background px-3" />
            <button type="submit" class="h-11 rounded-md border border-border px-4 text-sm font-medium hover:bg-accent">Search</button>
        </form>
        <button v-if="canManage" type="button" class="h-11 self-start rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground" @click="openCreate">Add product</button>
        <ProductTable :products="products" :can-manage="canManage" @edit="openEdit" @deactivate="deactivate" />
        <CenterModal
            :open="editorOpen"
            :title="editing ? 'Edit product' : 'Add product'"
            :description="editing ? 'Update the selected product details.' : 'Add a product to the catalog.'"
            size="xl"
            @update:open="(open) => open ? editorOpen = true : closeEditor()"
        >
            <ProductEditor :form="form" :editing="editing" :categories="categories" :units="units" :taxes="taxes" @save="save" @cancel="closeEditor" @update:field="updateFormField" />
        </CenterModal>
    </main>
</template>
