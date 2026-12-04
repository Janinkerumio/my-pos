<script setup>
import { computed, nextTick, ref, watch } from 'vue';
import { Plus, X } from '@lucide/vue';
import Money from '@/components/pos/Money.vue';
import NumericKeypad from '@/components/pos/NumericKeypad.vue';
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

const props = defineProps({
    open: Boolean,
    total: { type: Number, default: 0 },
    busy: Boolean,
    paymentMethods: { type: Array, default: () => [] },
});
const emit = defineEmits(['close', 'complete']);

const tenders = ref([]);
const amountInputs = ref([]);
const activeIndex = ref(0);
const replaceOnNextKey = ref(true);

const due = computed(() => props.total);
const remaining = computed(() => due.value - tenders.value.reduce((sum, row) => sum + toCents(row.amount), 0));
const singleCashTender = computed(() => tenders.value.length === 1 && methodFor(tenders.value[0])?.type === 'cash');
const activeTender = computed(() => tenders.value[activeIndex.value] ?? null);

const canSubmit = computed(() => !props.busy
    && tenders.value.length > 0
    && (remaining.value === 0 || (singleCashTender.value && remaining.value < 0))
    && tenders.value.every((row) => row.payment_method_id && toCents(row.amount) >= 1 && (!methodFor(row)?.requires_reference || row.reference)));

const quickAmounts = computed(() => {
    if (!activeTender.value) return [];

    const others = tenders.value.reduce((sum, row, index) => sum + (index === activeIndex.value ? 0 : toCents(row.amount)), 0);
    const target = due.value - others;

    if (target <= 0) return [];

    const quick = [{ label: 'Exact', cents: target }];

    if (methodFor(activeTender.value)?.type !== 'cash') return quick;

    const bills = [...new Set([5000, 10000, 50000, 100000].map((step) => Math.ceil(target / step) * step))].filter((cents) => cents > target);

    return quick.concat(bills.slice(0, 2).map((cents) => ({ cents })));
});

function toCents(value) {
    return Math.round((Number(value) || 0) * 100);
}

function methodFor(tender) {
    return props.paymentMethods.find((method) => method.id === Number(tender.payment_method_id));
}

function sanitizeAmount(value) {
    const [whole, ...decimals] = String(value).replace(/[^\d.]/g, '').split('.');
    const integer = whole.replace(/^0+(?=\d)/, '').slice(0, 9);

    return decimals.length ? `${integer || '0'}.${decimals.join('').slice(0, 2)}` : integer;
}

function makeTender(method = null, amount = 0) {
    return { payment_method_id: method?.id ?? '', amount: (amount / 100).toFixed(2), reference: '' };
}

function focusAmount(index) {
    activeIndex.value = index;
    replaceOnNextKey.value = true;
    
    if (!window.matchMedia?.('(pointer: fine)').matches) return;
    nextTick(() => amountInputs.value[index]?.focus());
}

function reset() {
    const cash = props.paymentMethods.find((method) => method.type === 'cash') ?? props.paymentMethods[0];
    tenders.value = cash ? [makeTender(cash, due.value)] : [];
    focusAmount(0);
}

function addTender() {
    const used = new Set(tenders.value.map((row) => Number(row.payment_method_id)));
    const method = props.paymentMethods.find((option) => !used.has(option.id)) ?? props.paymentMethods[0];
    if (!method) return;
    tenders.value.push(makeTender(method, Math.max(0, remaining.value)));
    focusAmount(tenders.value.length - 1);
}

function removeTender(index) {
    tenders.value.splice(index, 1);
    if (activeIndex.value >= index) activeIndex.value = Math.max(0, activeIndex.value - 1);
    replaceOnNextKey.value = true;
}

function onAmountFocus(index, event) {
    activeIndex.value = index;
    replaceOnNextKey.value = true;
    event.target.select();
}

function onAmountInput(tender, event) {
    tender.amount = sanitizeAmount(event.target.value);
    if (event.target.value !== tender.amount) event.target.value = tender.amount;
    replaceOnNextKey.value = false;
}

function pressKey(key) {
    const tender = activeTender.value;
    if (!tender) return;
    const current = replaceOnNextKey.value ? '' : String(tender.amount ?? '');
    if (key === '.' && current.includes('.')) return;
    tender.amount = sanitizeAmount(current + key);
    replaceOnNextKey.value = false;
}

function backspace() {
    const tender = activeTender.value;
    if (!tender) return;
    tender.amount = replaceOnNextKey.value ? '' : String(tender.amount ?? '').slice(0, -1);
    replaceOnNextKey.value = false;
}

function clearAmount() {
    if (!activeTender.value) return;
    activeTender.value.amount = '';
    replaceOnNextKey.value = false;
}

function setQuickAmount(cents) {
    if (!activeTender.value) return;
    activeTender.value.amount = (cents / 100).toFixed(2);
    replaceOnNextKey.value = true;
}

function submit() {
    if (!canSubmit.value) return;
    const normalized = tenders.value.map((row) => ({
        payment_method_id: Number(row.payment_method_id),
        amount_cents: toCents(row.amount),
        reference: row.reference || undefined,
    }));
    const onlyCash = normalized.length === 1 && props.paymentMethods.find((method) => method.id === normalized[0].payment_method_id)?.type === 'cash';
    const payload = onlyCash
        ? { payment_method_id: normalized[0].payment_method_id, tendered_cents: normalized[0].amount_cents }
        : { payments: normalized };
    emit('complete', payload);
}

watch(() => props.open, (open) => {
    if (open) reset();
});
</script>

<template>
    <div v-if="open" class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4" @click.self="emit('close')">
        <section role="dialog" aria-modal="true" aria-labelledby="payment-title" class="max-h-[calc(100svh-2rem)] w-full max-w-lg overflow-y-auto rounded-xl border border-border bg-card p-6 shadow-xl md:max-w-3xl">
            <div class="flex items-center justify-between"><div><h2 id="payment-title" class="text-lg font-semibold">Take payment</h2><p class="mt-1 text-sm text-muted-foreground">Type the amount or tap the keypad.</p></div><button @click="emit('close')" class="grid size-10 place-items-center rounded-md hover:bg-muted" aria-label="Close payment"><X class="size-5" /></button></div>
            <div class="mt-5 grid gap-x-6 gap-y-4 md:grid-cols-[minmax(0,1fr)_17rem]">
                <div class="flex flex-col gap-4">
                    <p class="flex items-center justify-between border-b border-border pb-4 text-sm"><span>Amount due</span><strong class="text-lg tabular-nums"><Money :cents="due" /></strong></p>
                    <div class="flex flex-col gap-3">
                        <div v-for="(tender, index) in tenders" :key="index" class="grid gap-3 rounded-lg border p-3 transition-colors sm:grid-cols-[1fr_1fr_auto]" :class="index === activeIndex ? 'border-ring' : 'border-border'">
                            <label class="text-xs font-medium text-muted-foreground">Method<SearchableSelect v-model="tender.payment_method_id" :options="paymentMethods.map((method) => ({ value: method.id, label: method.name }))" placeholder="Select method" search-placeholder="Search methods..." button-class="mt-1 text-sm" /></label>
                            <label class="text-xs font-medium text-muted-foreground">Amount (PHP)<input :ref="(element) => { if (element) amountInputs[index] = element; }" :value="tender.amount" @input="onAmountInput(tender, $event)" @focus="onAmountFocus(index, $event)" @keydown.enter.prevent="submit" type="text" inputmode="decimal" autocomplete="off" placeholder="0.00" class="mt-1 h-11 w-full rounded-md border border-input bg-background px-3 text-right text-base font-medium tabular-nums text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" /></label>
                            <button v-if="tenders.length > 1" type="button" @click="removeTender(index)" class="mt-auto grid size-11 place-items-center rounded-md hover:bg-muted" aria-label="Remove payment"><X class="size-4" /></button>
                            <label v-if="methodFor(tender)?.requires_reference" class="text-xs font-medium text-muted-foreground sm:col-span-3">Reference number<input v-model="tender.reference" type="text" maxlength="120" class="mt-1 h-11 w-full rounded-md border border-input bg-background px-3 text-sm text-foreground" /></label>
                        </div>
                        <button v-if="paymentMethods.length > 1" type="button" @click="addTender" class="inline-flex min-h-10 items-center gap-2 self-start rounded-md px-3 text-sm font-medium hover:bg-muted"><Plus class="size-4" />Add payment method</button>
                    </div>
                </div>
                <NumericKeypad class="md:col-start-2 md:row-span-2 md:row-start-1" :quick-amounts="quickAmounts" :disabled="busy || !activeTender" @press="pressKey" @backspace="backspace" @clear="clearAmount" @quick="setQuickAmount" />
                <div class="md:self-end">
                    <div class="flex items-center justify-between border-t border-border pt-4 text-sm"><span>{{ remaining > 0 ? 'Remaining' : remaining < 0 ? (singleCashTender ? 'Change due' : 'Overpaid') : 'Payment total' }}</span><strong class="text-lg tabular-nums" :class="remaining < 0 && !singleCashTender ? 'text-destructive' : ''"><Money :cents="Math.abs(remaining)" /></strong></div>
                    <p v-if="remaining < 0 && tenders.length > 1" class="mt-2 text-xs text-destructive">Split payment amounts must equal the amount due.</p>
                    <button @click="submit" :disabled="!canSubmit" class="mt-5 h-14 w-full rounded-md bg-primary font-semibold text-primary-foreground disabled:opacity-40">{{ busy ? 'Completing sale…' : 'Complete sale' }}</button>
                </div>
            </div>
        </section>
    </div>
</template>
