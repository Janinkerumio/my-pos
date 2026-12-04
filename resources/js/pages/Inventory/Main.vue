<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { inventory as inventoryIndex } from '@/routes/app';
import { store as saveAdjustment } from '@/routes/api/inventory/adjustments';
import { products as inventoryProducts } from '@/routes/api/inventory';
import { apiFetch } from '@/lib/apiFetch';
import CenterModal from '@/components/ui/CenterModal.vue';
import ListPagination from '@/components/ListPagination.vue';
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Inventory' }] } });
const props = defineProps({ products: { type: Object, required: true }, movements: { type: Object, required: true }, search: { type: String, default: '' }, canAdjust: Boolean });
const search = ref(props.search);
const modalOpen = ref(false);
const adjustableProducts = ref([]);
const loadingProducts = ref(false);
const productsError = ref('');
const productOptionsLoaded = ref(false);
const form = useForm({ product_id: '', direction: 'in', quantity: '', reason: '' });
const productOptions = computed(() => adjustableProducts.value.map((product) => ({ value: product.id, label: `${product.name} · ${product.stock} ${product.unit || ''}` })));
const directionOptions = [{ value: 'in', label: 'Stock received' }, { value: 'out', label: 'Stock removed' }];
const find = () => router.get(inventoryIndex().url, { search: search.value.trim() || undefined }, { preserveState: true, preserveScroll: true, replace: true });
const record = () => form.post(saveAdjustment().url, { preserveScroll: true, onSuccess: () => { modalOpen.value = false; form.reset(); } });

async function openAdjustment() {
    modalOpen.value = true;
    if (productOptionsLoaded.value || loadingProducts.value) return;

    loadingProducts.value = true;
    productsError.value = '';
    try {
        const response = await apiFetch(inventoryProducts());
        adjustableProducts.value = response.products;
        productOptionsLoaded.value = true;
    } catch (error) {
        productsError.value = error.message;
    } finally {
        loadingProducts.value = false;
    }
}
</script>

<template>
    <Head title="Inventory" />
    <main class="mx-auto flex w-full max-w-[1440px] flex-col gap-6 p-4 md:p-8">
        <header class="space-y-1"><p class="text-sm text-muted-foreground">Stock control</p><h1 class="text-2xl font-semibold tracking-tight">Inventory</h1><p class="text-sm text-muted-foreground">Review tracked stock and record auditable stock changes.</p></header>
        <section class="flex flex-wrap items-center gap-3">
            <form class="flex min-w-56 flex-1 gap-2" role="search" @submit.prevent="find"><input v-model="search" type="search" maxlength="120" placeholder="Search product or barcode" class="h-11 min-w-0 flex-1 rounded-md border border-input bg-background px-3" aria-label="Search inventory" /><button class="h-11 rounded-md border border-border px-4 text-sm font-medium hover:bg-accent">Search</button></form>
            <button v-if="canAdjust" class="h-11 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground" @click="openAdjustment">Adjust stock</button>
        </section>
        <section class="overflow-hidden rounded-xl border border-border bg-card">
            <div class="border-b border-border px-5 py-4"><h2 class="font-semibold">Tracked products</h2><p class="mt-1 text-sm text-muted-foreground">Current stock on hand.</p></div>
            <div v-if="products.data.length" class="overflow-x-auto"><table class="w-full min-w-[620px] text-left text-sm"><thead class="bg-muted/40 text-xs text-muted-foreground"><tr><th class="px-5 py-3 font-medium">Product</th><th class="px-5 py-3 font-medium">Barcode</th><th class="px-5 py-3 text-right font-medium">On hand</th><th class="px-5 py-3 font-medium">Unit</th></tr></thead><tbody class="divide-y divide-border"><tr v-for="product in products.data" :key="product.id"><td class="px-5 py-3 font-medium">{{ product.name }}</td><td class="px-5 py-3 text-muted-foreground">{{ product.barcode || '—' }}</td><td class="px-5 py-3 text-right tabular-nums" :class="product.stock <= 0 ? 'text-destructive' : ''">{{ product.stock.toLocaleString(undefined, { maximumFractionDigits: 3 }) }}</td><td class="px-5 py-3 text-muted-foreground">{{ product.unit || '—' }}</td></tr></tbody></table></div>
            <p v-else class="px-5 py-10 text-center text-sm text-muted-foreground">No tracked products match this search.</p>
            <ListPagination :paginator="products" label="Tracked products" />
        </section>
        <section class="overflow-hidden rounded-xl border border-border bg-card">
            <div class="border-b border-border px-5 py-4"><h2 class="font-semibold">Stock movement history</h2><p class="mt-1 text-sm text-muted-foreground">Sales, voids, and manual adjustments.</p></div>
            <div v-if="movements.data.length" class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm"><thead class="bg-muted/40 text-xs text-muted-foreground"><tr><th class="px-5 py-3 font-medium">When</th><th class="px-5 py-3 font-medium">Product</th><th class="px-5 py-3 font-medium">Movement</th><th class="px-5 py-3 text-right font-medium">Quantity</th><th class="px-5 py-3 font-medium">Recorded by / note</th></tr></thead><tbody class="divide-y divide-border"><tr v-for="movement in movements.data" :key="movement.id"><td class="whitespace-nowrap px-5 py-3 text-muted-foreground">{{ new Date(movement.created_at).toLocaleString() }}</td><td class="px-5 py-3 font-medium">{{ movement.product }}</td><td class="px-5 py-3 capitalize">{{ movement.type.replaceAll('_', ' ') }}</td><td class="px-5 py-3 text-right tabular-nums">{{ movement.type.endsWith('_out') || movement.type === 'sale' ? '−' : '+' }}{{ movement.quantity.toLocaleString(undefined, { maximumFractionDigits: 3 }) }}</td><td class="px-5 py-3"><span>{{ movement.user }}</span><span v-if="movement.note" class="block max-w-sm truncate text-xs text-muted-foreground">{{ movement.note }}</span></td></tr></tbody></table></div>
            <p v-else class="px-5 py-10 text-center text-sm text-muted-foreground">No stock movements recorded yet.</p>
            <ListPagination :paginator="movements" label="Stock movements" />
        </section>
    </main>
    <CenterModal :open="modalOpen" title="Adjust stock" description="Record stock received or removed. This change is saved to the movement history." @update:open="modalOpen = $event">
        <form class="flex flex-col gap-4" @submit.prevent="record">
            <label class="text-sm font-medium">Product<SearchableSelect v-model="form.product_id" :options="productOptions" :disabled="loadingProducts || Boolean(productsError)" placeholder="Select a product" search-placeholder="Search products..." button-class="mt-2" /><span v-if="loadingProducts" class="mt-1 block text-sm text-muted-foreground">Loading stock-tracked products...</span><span v-if="productsError" class="mt-1 flex items-center gap-3 text-sm text-destructive"><span>{{ productsError }}</span><button type="button" class="font-medium underline" @click="openAdjustment">Retry</button></span><span v-if="form.errors.product_id" class="mt-1 block text-sm text-destructive">{{ form.errors.product_id }}</span></label>
            <label class="text-sm font-medium">Adjustment<SearchableSelect v-model="form.direction" :options="directionOptions" button-class="mt-2" /></label>
            <label class="text-sm font-medium">Quantity<input v-model="form.quantity" type="number" min="0.001" step="0.001" required class="mt-2 h-11 w-full rounded-md border border-input bg-background px-3" /><span v-if="form.errors.quantity" class="mt-1 block text-sm text-destructive">{{ form.errors.quantity }}</span></label>
            <label class="text-sm font-medium">Reason<input v-model="form.reason" type="text" maxlength="255" required placeholder="For example, damaged items or delivery received" class="mt-2 h-11 w-full rounded-md border border-input bg-background px-3" /><span v-if="form.errors.reason" class="mt-1 block text-sm text-destructive">{{ form.errors.reason }}</span></label>
            <div class="flex justify-end gap-2"><button type="button" class="h-10 rounded-md border border-border px-4 text-sm" @click="modalOpen = false">Cancel</button><button :disabled="form.processing" class="h-10 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground disabled:opacity-50">{{ form.processing ? 'Saving…' : 'Record adjustment' }}</button></div>
        </form>
    </CenterModal>
</template>
