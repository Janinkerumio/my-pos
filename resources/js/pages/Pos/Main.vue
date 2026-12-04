<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { sales } from '@/routes/app';
import { open } from '@/routes/api/shifts';
import { checkout } from '@/routes/api/sales';
import salesApi from '@/routes/api/sales';
import appRoutes from '@/routes/app';
import { search } from '@/routes/api/products';
import { useCart } from '@/composables/useCart';
import { useCashDrawer } from '@/composables/useCashDrawer';
import { apiFetch } from '@/lib/apiFetch';
import CashDrawerControl from '@/components/pos/CashDrawerControl.vue';
import ProductGrid from '@/pages/Pos/Partials/ProductGrid.vue';
import CartPanel from '@/pages/Pos/Partials/CartPanel.vue';
import PaymentModal from '@/pages/Pos/Modals/PaymentModal.vue';
import ReceiptPreview from '@/pages/Pos/Modals/ReceiptPreview.vue';

defineOptions({ layout: { title: 'Cashier terminal' } });
const props = defineProps({ products: Array, categories: Array, cashMethods: Array, paymentMethods: Array, shift: Object });
const { items, clientUuid, total, add, adjust, setQuantity, remove, clear, restore, rotateAttempt } = useCart();
const { openDrawer } = useCashDrawer();
const currentProducts = ref(props.products ?? []);
const currentProductFilters = ref({});
const currentShift = ref(props.shift);
const error = ref('');
const busy = ref(false);
const payOpen = ref(false);
const receipt = ref(null);
const autoPrintBlocked = ref(false);
const heldOpen = ref(false);
const heldTickets = ref([]);

async function searchProducts(filters, page = 1) {
    try {
        currentProductFilters.value = filters;
        currentProducts.value = (await apiFetch(search({ query: { ...filters, page } }))).products;
    } catch (requestError) {
        error.value = requestError.message;
    }
}

async function startShift(openingFloatCents) {
    busy.value = true;
    error.value = '';
    try {
        currentShift.value = (await apiFetch(open(), { opening_float_cents: openingFloatCents })).shift;
    } catch (requestError) {
        error.value = requestError.message;
    } finally {
        busy.value = false;
    }
}

function openPayment() {
    if (!items.value.length || !props.paymentMethods?.length) return;
    error.value = '';
    payOpen.value = true;
}

function paymentUsesCash(paymentData) {
    const payments = Array.isArray(paymentData) ? paymentData : (paymentData.payments ?? [paymentData]);

    return payments.some((payment) => {
        const method = props.paymentMethods?.find((option) => option.id === Number(payment.payment_method_id));

        return method?.opens_drawer || method?.type === 'cash';
    });
}

async function refreshHeldTickets() {
    try {
        heldTickets.value = (await apiFetch(salesApi.held())).tickets;
    } catch (requestError) {
        error.value = requestError.message;
    }
}

async function holdCurrentTicket() {
    if (!items.value.length) return;
    busy.value = true;
    error.value = '';
    try {
        await apiFetch(salesApi.hold(), {
            client_uuid: clientUuid.value,
            items: items.value.map((item) => ({ product_id: item.id, quantity: item.quantity })),
        });
        clear();
        await refreshHeldTickets();
    } catch (requestError) {
        error.value = requestError.message;
    } finally {
        busy.value = false;
    }
}

function resumeTicket(ticket) {
    restore(ticket);
    heldOpen.value = false;
}

async function completeSale(paymentData) {
    const printWindow = window.open('about:blank', '_blank');
    if (printWindow) {
        printWindow.opener = null;
        printWindow.document.title = 'Preparing receipt';
        printWindow.document.body.textContent = 'Sale is processing. Your receipt will open for printing when the sale is complete.';
    }

    busy.value = true;
    error.value = '';
    try {
        const payload = {
            client_uuid: clientUuid.value,
            items: items.value.map((item) => ({ product_id: item.id, quantity: item.quantity })),
        };
        Object.assign(payload, paymentData);
        const data = await apiFetch(checkout(), payload);
        receipt.value = data.receipt;
        autoPrintBlocked.value = !printWindow;
        payOpen.value = false;
        clear();
        if (printWindow && !printWindow.closed) {
            printWindow.location.replace(appRoutes.sales.receipt.print(data.receipt.sale_id).url);
        }
        if (paymentUsesCash(paymentData)) void openDrawer();
    } catch (requestError) {
        printWindow?.close();
        if (requestError.status === 422) rotateAttempt();
        error.value = requestError.message;
    } finally {
        busy.value = false;
    }
}

function printReceipt() {
    if (!receipt.value?.sale_id) return;
    window.open(appRoutes.sales.receipt.print(receipt.value.sale_id).url, '_blank', 'noopener,noreferrer');
}
</script>

<template>
    <Head title="Cashier terminal" />
    <div class="flex min-h-[calc(100svh-4rem)] flex-col lg:flex-row">
        <ProductGrid :products="currentProducts" :categories="categories" @search="searchProducts" @page="(page) => searchProducts(currentProductFilters, page)" @add="add">
            <template #actions>
                <CashDrawerControl />
                <button @click="heldOpen = true; refreshHeldTickets()" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-border px-4 text-sm font-medium hover:bg-muted">Held tickets</button>
                <Link :href="sales().url" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-border px-4 text-sm font-medium hover:bg-muted">Sales history</Link>
            </template>
        </ProductGrid>
        <CartPanel :items="items" :total="total" :shift="currentShift" :busy="busy" :has-cash-method="Boolean(paymentMethods?.length)" @start-shift="startShift" @adjust="adjust" @quantity="setQuantity" @remove="remove" @pay="openPayment" @hold="holdCurrentTicket" />
    </div>
    <div v-if="error" role="alert" class="fixed bottom-4 left-4 right-4 z-40 mx-auto max-w-xl rounded-md border border-destructive/30 bg-background px-4 py-3 text-sm text-destructive shadow-lg">{{ error }}<button @click="error = ''" class="float-right font-semibold">Dismiss</button></div>
    <PaymentModal :open="payOpen" :total="total" :busy="busy" :payment-methods="paymentMethods" @close="payOpen = false" @complete="completeSale" />
    <ReceiptPreview :receipt="receipt" :auto-print-blocked="autoPrintBlocked" @close="receipt = null; autoPrintBlocked = false" @print="printReceipt" />
    <div v-if="heldOpen" class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4" @click.self="heldOpen = false">
        <section role="dialog" aria-modal="true" aria-labelledby="held-title" class="w-full max-w-lg overflow-hidden rounded-xl border border-border bg-card shadow-xl">
            <header class="flex items-center justify-between border-b border-border p-5"><div><h2 id="held-title" class="text-lg font-semibold">Held tickets</h2><p class="mt-1 text-sm text-muted-foreground">Resume a saved draft from this shift.</p></div><button @click="heldOpen = false" class="min-h-10 rounded-md px-3 hover:bg-muted">Close</button></header>
            <div v-if="heldTickets.length" class="max-h-[60vh] divide-y divide-border overflow-y-auto">
                <article v-for="ticket in heldTickets" :key="ticket.id" class="flex items-center justify-between gap-4 p-5"><div><p class="font-medium">{{ ticket.items.length }} items</p><p class="mt-1 text-xs text-muted-foreground">Saved {{ new Date(ticket.created_at).toLocaleString() }}</p></div><div class="flex items-center gap-4"><strong class="tabular-nums">{{ new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(ticket.total_cents / 100) }}</strong><button @click="resumeTicket(ticket)" class="min-h-10 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground">Resume</button></div></article>
            </div>
            <p v-else class="p-8 text-center text-sm text-muted-foreground">No held tickets on this shift.</p>
        </section>
    </div>
</template>
