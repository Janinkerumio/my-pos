<script setup>
import { ref } from 'vue';
import { Search } from '@lucide/vue';
import ProductTile from '@/components/pos/ProductTile.vue';
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

const props = defineProps({ products: { type: Object, default: () => ({ data: [], current_page: 1, last_page: 1, from: null, to: null, total: 0 }) }, categories: { type: Array, default: () => [] } });
const emit = defineEmits(['search', 'add', 'page']);
const query = ref('');
const categoryId = ref('');

function searchProducts() {
    emit('search', { q: query.value || undefined, category_id: categoryId.value || undefined });
}
const categoryOptions = [{ value: '', label: 'All categories' }, ...props.categories.map((category) => ({ value: category.id, label: category.name }))];
</script>

<template>
    <section class="min-w-0 flex-1 p-4 md:p-6">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div><h1 class="text-xl font-semibold">New sale</h1><p class="mt-1 text-sm text-muted-foreground">Find a product or scan its barcode.</p></div>
            <slot name="actions" />
        </div>
        <div class="mb-4 flex flex-wrap gap-3">
            <label class="relative min-w-56 flex-1">
                <Search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <input v-model="query" @input="searchProducts" class="h-12 w-full rounded-md border border-input bg-card pl-10 pr-3 outline-none focus:ring-2 focus:ring-ring" placeholder="Search products or barcode" aria-label="Search products" />
            </label>
            <SearchableSelect v-model="categoryId" :options="categoryOptions" placeholder="All categories" search-placeholder="Search categories..." button-class="h-12 min-w-44 bg-card" aria-label="Filter by category" @change="searchProducts" />
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
            <ProductTile v-for="product in products.data" :key="product.id" :product="product" @select="$emit('add', $event)" />
            <p v-if="!products.data.length" class="col-span-full rounded-lg border border-dashed border-border p-8 text-center text-sm text-muted-foreground">No matching products.</p>
        </div>
        <nav v-if="products.last_page > 1" class="mt-5 flex items-center justify-between gap-3 border-t border-border pt-4" aria-label="Product result pages">
            <p class="text-xs text-muted-foreground">{{ products.from }}–{{ products.to }} of {{ products.total }}</p>
            <div class="flex items-center gap-2">
                <button type="button" class="h-10 rounded-md border border-border px-3 text-sm disabled:cursor-not-allowed disabled:opacity-50" :disabled="products.current_page <= 1" @click="emit('page', products.current_page - 1)">Previous</button>
                <span class="text-sm tabular-nums">{{ products.current_page }} / {{ products.last_page }}</span>
                <button type="button" class="h-10 rounded-md border border-border px-3 text-sm disabled:cursor-not-allowed disabled:opacity-50" :disabled="products.current_page >= products.last_page" @click="emit('page', products.current_page + 1)">Next</button>
            </div>
        </nav>
    </section>
</template>
