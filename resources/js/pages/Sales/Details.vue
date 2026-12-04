<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { sales } from '@/routes/app';
import appRoutes from '@/routes/app';
import salesApi from '@/routes/api/sales';
import { apiFetch } from '@/lib/apiFetch';
import SaleDetails from '@/pages/Sales/Partials/SaleDetails.vue';
import Money from '@/components/pos/Money.vue';
import SearchableSelect from '@/components/ui/SearchableSelect.vue';
import { Printer, X } from '@lucide/vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Sales', href: '/sales' }, { title: 'Receipt' }] } });
const props = defineProps({ sale: { type: Object, required: true }, canVoid: Boolean, canRefund: Boolean, canReprint: Boolean, reasons: { type: Array, default: () => [] }, paymentMethods: { type: Array, default: () => [] } });
const modal = ref('');
const busy = ref(false);
const error = ref('');
const form = ref({ reason_id: '', reason: '', manager_pin: '', payment_method_id: '', reference: '' });
const reasonOptions = () => [{ value: '', label: 'Other / enter a reason' }, ...props.reasons.filter((row) => row.type === modal.value).map((row) => ({ value: row.id, label: row.name }))];
const paymentOptions = props.paymentMethods.map((method) => ({ value: method.id, label: method.name }));

function openModal(type) {
    modal.value = type;
    error.value = '';
    form.value = { reason_id: '', reason: '', manager_pin: '', payment_method_id: props.paymentMethods[0]?.id ?? '', reference: '' };
}

function reprintReceipt() {
    window.open(appRoutes.sales.receipt.print(props.sale.id).url, '_blank', 'noopener,noreferrer');
}

async function submitAction() {
    busy.value = true;
    error.value = '';
    try {
        const payload = { reason_id: form.value.reason_id || null, reason: form.value.reason };
        if (modal.value === 'void') payload.manager_pin = form.value.manager_pin;
        else {
            payload.payment_method_id = Number(form.value.payment_method_id);
            payload.reference = form.value.reference || null;
        }
        const endpoint = modal.value === 'void' ? salesApi.voidAction(props.sale.id) : salesApi.refundAction(props.sale.id);
        await apiFetch(endpoint, payload);
        modal.value = '';
        router.reload();
    } catch (requestError) {
        error.value = requestError.message;
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <Head :title="`Receipt ${sale.receipt_no}`" />
    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <header class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-2xl font-semibold">Sale receipt</h1><p class="mt-1 font-mono text-sm text-muted-foreground">{{ sale.receipt_no }}</p></div><div class="flex flex-wrap gap-2"><button v-if="canReprint" @click="reprintReceipt" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-border px-4 text-sm font-medium hover:bg-muted"><Printer class="size-4" aria-hidden="true" />Reprint receipt</button><button v-if="canRefund" @click="openModal('refund')" class="inline-flex min-h-11 items-center rounded-md border border-border px-4 text-sm font-medium hover:bg-muted">Refund sale</button><button v-if="canVoid" @click="openModal('void')" class="inline-flex min-h-11 items-center rounded-md border border-destructive/40 px-4 text-sm font-medium text-destructive hover:bg-destructive/5">Void sale</button><Link :href="sales().url" class="inline-flex h-11 items-center rounded-md border border-border px-4 font-medium">Back to sales</Link></div></header>
        <SaleDetails :sale="sale" />
    </main>
    <div v-if="modal" class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4" @click.self="modal = ''">
        <section role="dialog" aria-modal="true" class="w-full max-w-md rounded-xl border border-border bg-card p-6 shadow-xl">
            <div class="flex items-center justify-between"><div><h2 class="text-lg font-semibold">{{ modal === 'void' ? 'Void sale' : 'Refund sale' }}</h2><p class="mt-1 text-sm text-muted-foreground">Sale total <Money :cents="sale.total_cents" /></p></div><button @click="modal = ''" class="grid size-10 place-items-center rounded-md hover:bg-muted" aria-label="Close"><X class="size-5" /></button></div>
            <p v-if="modal === 'refund'" class="mt-4 rounded-md bg-muted/60 p-3 text-sm text-muted-foreground">This records a full refund as a separate numbered transaction.</p>
            <form class="mt-4 flex flex-col gap-4" @submit.prevent="submitAction">
                <label v-if="modal === 'refund'" class="text-sm font-medium">Refund method<SearchableSelect v-model="form.payment_method_id" :options="paymentOptions" placeholder="Select a method" search-placeholder="Search methods..." button-class="mt-2" /></label>
                <label v-if="modal === 'refund' && paymentMethods.find((method) => method.id === Number(form.payment_method_id))?.requires_reference" class="text-sm font-medium">Reference number<input v-model="form.reference" required maxlength="120" class="mt-2 h-11 w-full rounded-md border border-input bg-background px-3" /></label>
                <label class="text-sm font-medium">Reason<SearchableSelect v-model="form.reason_id" :options="reasonOptions()" placeholder="Select a reason" search-placeholder="Search reasons..." button-class="mt-2" /></label>
                <label class="text-sm font-medium">Details<input v-model="form.reason" required maxlength="255" class="mt-2 h-11 w-full rounded-md border border-input bg-background px-3" placeholder="Describe why this is being recorded" /></label>
                <label v-if="modal === 'void'" class="text-sm font-medium">Manager PIN<input v-model="form.manager_pin" required type="password" inputmode="numeric" maxlength="8" autocomplete="off" class="mt-2 h-11 w-full rounded-md border border-input bg-background px-3" /></label>
                <p v-if="error" role="alert" class="text-sm text-destructive">{{ error }}</p>
                <button :disabled="busy" class="min-h-12 rounded-md bg-primary px-4 font-medium text-primary-foreground disabled:opacity-50">{{ busy ? 'Saving…' : (modal === 'void' ? 'Confirm void' : 'Record refund') }}</button>
            </form>
        </section>
    </div>
</template>
