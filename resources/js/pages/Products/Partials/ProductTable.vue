<script setup>
import Money from '@/components/pos/Money.vue';
import ListPagination from '@/components/ListPagination.vue';

defineProps({ products: { type: Object, required: true }, canManage: Boolean });
defineEmits(['edit', 'deactivate']);
</script>

<template>
    <section class="overflow-hidden rounded-lg border border-border bg-card">
        <div class="border-b border-border px-5 py-4"><h2 class="font-semibold">Product catalog</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-muted/50 text-xs uppercase tracking-wide text-muted-foreground"><tr><th class="px-4 py-3">Product</th><th class="px-4 py-3">Barcode</th><th class="px-4 py-3">Category</th><th class="px-4 py-3">Price</th><th class="px-4 py-3">Stock</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y divide-border">
                    <tr v-for="product in products.data" :key="product.id" :class="product.is_active ? '' : 'text-muted-foreground opacity-60'">
                        <td class="px-4 py-3 font-medium">{{ product.name }}</td><td class="px-4 py-3">{{ product.barcode || '—' }}</td><td class="px-4 py-3">{{ product.category?.name || '—' }}</td><td class="px-4 py-3 text-right"><Money :cents="product.price_cents" /></td><td class="px-4 py-3 tabular-nums">{{ product.track_stock ? product.stock : 'Not tracked' }}</td><td class="px-4 py-3">{{ product.is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="space-x-3 px-4 py-3"><template v-if="canManage"><button type="button" class="text-primary hover:underline" @click="$emit('edit', product)">Edit</button><button v-if="product.is_active" type="button" class="text-destructive hover:underline" @click="$emit('deactivate', product)">Deactivate</button></template><span v-else class="text-muted-foreground">View only</span></td>
                    </tr>
                    <tr v-if="products.data.length === 0"><td colspan="7" class="px-4 py-10 text-center text-muted-foreground">No products match this search.</td></tr>
                </tbody>
            </table>
        </div>
        <ListPagination :paginator="products" label="Products" />
    </section>
</template>
