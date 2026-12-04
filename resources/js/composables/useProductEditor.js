import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import ProductsController from '@/actions/App/Http/Controllers/ProductsController';
import { useConfirmation } from '@/composables/useConfirmation';

export function useProductEditor() {
    const { confirm } = useConfirmation();
    const editing = ref(null);
    const form = useForm({ name: '', barcode: '', category_id: '', unit_id: '', tax_id: '', price_cents: 0, track_stock: false, stock: 0 });

    function reset() {
        editing.value = null;
        form.defaults({ name: '', barcode: '', category_id: '', unit_id: '', tax_id: '', price_cents: 0, track_stock: false, stock: 0 });
        form.reset();
    }

    function edit(product) {
        editing.value = product;
        form.defaults({ name: product.name, barcode: product.barcode ?? '', category_id: product.category_id ?? '', unit_id: product.unit_id ?? '', tax_id: product.tax_id ?? '', price_cents: product.price_cents, track_stock: product.track_stock, stock: product.stock });
        form.reset();
    }

    function submit(onSuccess = () => {}) {
        const data = { ...form.data(), category_id: form.category_id || null, unit_id: form.unit_id || null, tax_id: form.tax_id || null, track_stock: Boolean(form.track_stock) };
        const options = { onSuccess: () => { reset(); onSuccess(); } };
        if (editing.value) form.transform(() => data).put(ProductsController.update.url(editing.value.id), options);
        else form.transform(() => data).post(ProductsController.store.url(), options);
    }

    async function deactivate(product) {
        const confirmed = await confirm({
            title: 'Deactivate product?',
            description: `Deactivate ${product.name}?`,
            confirmText: 'Deactivate product',
            variant: 'destructive',
        });

        if (confirmed) router.patch(ProductsController.deactivate.url(product.id));
    }

    return { editing, form, reset, edit, submit, deactivate };
}
