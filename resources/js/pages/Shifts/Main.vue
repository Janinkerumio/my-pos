<script setup>
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { BanknoteArrowDown, BanknoteArrowUp, DoorOpen, X } from '@lucide/vue';
import { open as openShift } from '@/routes/api/shifts';
import { store as recordCashMovement } from '@/routes/api/shifts/cash-movements';
import { close as closeShift } from '@/routes/api/shifts';
import { apiFetch } from '@/lib/apiFetch';
import Money from '@/components/pos/Money.vue';
import ListPagination from '@/components/ListPagination.vue';
import SearchableSelect from '@/components/ui/SearchableSelect.vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Shifts' }] } });
const props = defineProps({
    shift: { type: Object, default: null },
    shifts: { type: Object, required: true },
    reasons: { type: Array, default: () => [] },
    canViewAll: Boolean,
    canApproveVariance: Boolean,
    varianceLimitCents: { type: Number, default: 10000 },
});

const activeShift = ref(props.shift);
const openingFloat = ref('');
const busy = ref(false);
const error = ref('');
const cashModal = ref(null);
const movement = ref({ amount: '', reason_id: '', reason: '' });
const closeModal = ref(false);
const count = ref('');
const managerPin = ref('');
const expectedCash = computed(() => activeShift.value?.expected_cash ?? 0);
const movementReasons = computed(() => props.reasons.filter((reason) => reason.type === cashModal.value));
const movementReasonOptions = computed(() => [{ value: '', label: 'Other / enter a reason' }, ...movementReasons.value.map((reason) => ({ value: reason.id, label: reason.name }))]);

function cents(value) {
    return Math.round((Number(value) || 0) * 100);
}

async function startShift() {
    busy.value = true;
    error.value = '';
    try {
        activeShift.value = (await apiFetch(openShift(), { opening_float_cents: cents(openingFloat.value) })).shift;
        openingFloat.value = '';
    } catch (requestError) {
        error.value = requestError.message;
    } finally {
        busy.value = false;
    }
}

function openCashMovement(type) {
    cashModal.value = type;
    movement.value = { amount: '', reason_id: '', reason: '' };
    error.value = '';
}

async function saveCashMovement() {
    busy.value = true;
    error.value = '';
    try {
        const result = await apiFetch(recordCashMovement(), {
            type: cashModal.value,
            amount_cents: cents(movement.value.amount),
            reason_id: movement.value.reason_id || null,
            reason: movement.value.reason,
        });
        activeShift.value.expected_cash = cashModal.value === 'cash_in'
            ? expectedCash.value + result.movement.amount_cents
            : expectedCash.value - result.movement.amount_cents;
        activeShift.value.cash_movements ??= [];
        activeShift.value.cash_movements.unshift(result.movement);
        cashModal.value = null;
    } catch (requestError) {
        error.value = requestError.message;
    } finally {
        busy.value = false;
    }
}

async function finishShift() {
    busy.value = true;
    error.value = '';
    try {
        const payload = { counted_cash_cents: cents(count.value) };
        if (managerPin.value) payload.manager_pin = managerPin.value;
        activeShift.value = (await apiFetch(closeShift(), payload)).shift;
        closeModal.value = false;
        managerPin.value = '';
        router.reload();
    } catch (requestError) {
        error.value = requestError.message;
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <Head title="Shifts" />
    <main class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-8">
        <header>
            <p class="text-sm font-medium text-muted-foreground">Cash control</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Shifts</h1>
            <p class="mt-1 text-sm text-muted-foreground">Open a drawer, record cash movements, and reconcile the counted cash at close.</p>
        </header>

        <section v-if="activeShift?.status === 'open'" class="rounded-xl border border-border bg-card p-5 md:p-6">
            <div class="flex flex-wrap items-start justify-between gap-5">
                <div>
                    <span class="inline-flex rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-700 dark:text-emerald-300">Shift open</span>
                    <h2 class="mt-3 text-lg font-semibold">Your active drawer</h2>
                    <p class="mt-1 text-sm text-muted-foreground">Opened {{ new Date(activeShift.opened_at).toLocaleString() }}</p>
                </div>
                <div class="text-right"><p class="text-sm text-muted-foreground">Expected cash</p><p class="mt-1 text-2xl font-semibold"><Money :cents="activeShift.expected_cash" /></p></div>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                <div class="rounded-lg bg-muted/50 p-3"><p class="text-xs text-muted-foreground">Opening float</p><p class="mt-1 font-medium"><Money :cents="activeShift.opening_float" /></p></div>
                <button @click="openCashMovement('cash_in')" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md border border-border px-4 text-sm font-medium hover:bg-accent"><BanknoteArrowDown class="size-4" />Cash in</button>
                <button @click="openCashMovement('cash_out')" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md border border-border px-4 text-sm font-medium hover:bg-accent"><BanknoteArrowUp class="size-4" />Cash out</button>
            </div>
            <div v-if="activeShift.cash_movements?.length" class="mt-5 border-t border-border pt-4">
                <h3 class="text-sm font-semibold">Recent cash movements</h3>
                <div class="mt-2 divide-y divide-border rounded-lg border border-border">
                    <div v-for="entry in activeShift.cash_movements" :key="entry.id" class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 text-sm"><span><span class="font-medium capitalize">{{ entry.type.replace('_', ' ') }}</span><span class="ml-2 text-muted-foreground">{{ entry.reason }}</span><span class="ml-2 text-xs text-muted-foreground">{{ new Date(entry.created_at).toLocaleTimeString() }}</span></span><strong :class="entry.type === 'cash_in' ? 'text-emerald-700 dark:text-emerald-300' : ''">{{ entry.type === 'cash_in' ? '+' : '−' }}<Money :cents="entry.amount_cents" /></strong></div>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button @click="closeModal = true; count = (expectedCash / 100).toFixed(2); error = ''" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90"><DoorOpen class="size-4" />Count drawer and close shift</button>
            </div>
        </section>

        <section v-else-if="!activeShift || activeShift.status !== 'open'" class="rounded-xl border border-border bg-card p-5 md:p-6">
            <div class="flex items-start gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-lg bg-muted"><DoorOpen class="size-5" /></span><div><h2 class="font-semibold">Open a shift</h2><p class="mt-1 text-sm text-muted-foreground">Count the cash float before accepting sales.</p></div></div>
            <form class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end" @submit.prevent="startShift">
                <label class="w-full max-w-xs text-sm font-medium">Opening float (PHP)<input v-model="openingFloat" type="number" min="0" step="0.01" required inputmode="decimal" class="mt-2 h-11 w-full rounded-md border border-input bg-background px-3" /></label>
                <button :disabled="busy" class="inline-flex min-h-11 items-center justify-center rounded-md bg-primary px-5 font-medium text-primary-foreground disabled:opacity-50">{{ busy ? 'Opening…' : 'Open shift' }}</button>
            </form>
        </section>

        <div v-if="error" role="alert" class="rounded-md border border-destructive/30 bg-destructive/5 px-4 py-3 text-sm text-destructive">{{ error }}</div>

        <section class="overflow-hidden rounded-xl border border-border bg-card">
            <div class="border-b border-border px-5 py-4"><h2 class="font-semibold">{{ canViewAll ? 'Shift history' : 'Your shift history' }}</h2><p class="mt-1 text-sm text-muted-foreground">Opening float, expected cash, drawer count, and variance.</p></div>
            <div v-if="shifts.data.length" class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground"><tr><th class="px-5 py-3 font-medium">Cashier</th><th class="px-5 py-3 font-medium">Opened</th><th class="px-5 py-3 font-medium">Status</th><th class="px-5 py-3 text-right font-medium">Expected</th><th class="px-5 py-3 text-right font-medium">Counted</th><th class="px-5 py-3 text-right font-medium">Variance</th></tr></thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="row in shifts.data" :key="row.id">
                            <td class="px-5 py-3 font-medium">{{ row.cashier }}</td><td class="px-5 py-3 text-muted-foreground">{{ new Date(row.opened_at).toLocaleString() }}</td>
                            <td class="px-5 py-3"><span class="rounded-full px-2 py-1 text-xs" :class="row.status === 'open' ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-muted text-muted-foreground'">{{ row.status }}</span></td>
                            <td class="px-5 py-3 text-right"><Money :cents="row.expected_cash" /></td><td class="px-5 py-3 text-right"><Money :cents="row.counted_cash" /></td>
                            <td class="px-5 py-3 text-right" :class="row.variance && row.variance !== 0 ? 'text-destructive' : ''">{{ row.variance === null ? '—' : '' }}<Money v-if="row.variance !== null" :cents="Math.abs(row.variance)" /><span v-if="row.variance !== null">{{ row.variance < 0 ? ' short' : row.variance > 0 ? ' over' : '' }}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p v-else class="px-5 py-10 text-center text-sm text-muted-foreground">No shifts have been recorded yet.</p>
            <ListPagination :paginator="shifts" label="Shifts" />
        </section>
    </main>

    <div v-if="cashModal" class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4" @click.self="cashModal = null">
        <section role="dialog" aria-modal="true" class="w-full max-w-md rounded-xl border border-border bg-card p-6 shadow-xl">
            <div class="flex items-center justify-between"><div><h2 class="text-lg font-semibold">{{ cashModal === 'cash_in' ? 'Record cash in' : 'Record cash out' }}</h2><p class="mt-1 text-sm text-muted-foreground">This movement updates the expected drawer cash.</p></div><button class="grid size-10 place-items-center rounded-md hover:bg-muted" @click="cashModal = null" aria-label="Close"><X class="size-5" /></button></div>
            <form class="mt-5 flex flex-col gap-4" @submit.prevent="saveCashMovement">
                <label class="text-sm font-medium">Amount (PHP)<input v-model="movement.amount" type="number" min="0.01" step="0.01" required class="mt-2 h-12 w-full rounded-md border border-input bg-background px-3" /></label>
                <label class="text-sm font-medium">Reason<SearchableSelect v-model="movement.reason_id" :options="movementReasonOptions" placeholder="Select a reason" search-placeholder="Search reasons..." button-class="mt-2 h-12" /></label>
                <label class="text-sm font-medium">Details<input v-model="movement.reason" type="text" maxlength="255" required class="mt-2 h-12 w-full rounded-md border border-input bg-background px-3" placeholder="Why is cash moving?" /></label>
                <button :disabled="busy" class="min-h-12 rounded-md bg-primary px-4 font-medium text-primary-foreground disabled:opacity-50">{{ busy ? 'Saving…' : 'Record movement' }}</button>
            </form>
        </section>
    </div>

    <div v-if="closeModal" class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4" @click.self="closeModal = false">
        <section role="dialog" aria-modal="true" class="w-full max-w-md rounded-xl border border-border bg-card p-6 shadow-xl">
            <div class="flex items-center justify-between"><div><h2 class="text-lg font-semibold">Count and close drawer</h2><p class="mt-1 text-sm text-muted-foreground">Expected: <Money :cents="expectedCash" /></p></div><button class="grid size-10 place-items-center rounded-md hover:bg-muted" @click="closeModal = false" aria-label="Close"><X class="size-5" /></button></div>
            <form class="mt-5 flex flex-col gap-4" @submit.prevent="finishShift">
                <label class="text-sm font-medium">Counted cash (PHP)<input v-model="count" type="number" min="0" step="0.01" required class="mt-2 h-12 w-full rounded-md border border-input bg-background px-3" /></label>
                <label class="text-sm font-medium">Manager PIN <span class="font-normal text-muted-foreground">(required when variance exceeds <Money :cents="varianceLimitCents" />)</span><input v-model="managerPin" type="password" inputmode="numeric" autocomplete="off" maxlength="8" class="mt-2 h-12 w-full rounded-md border border-input bg-background px-3" /></label>
                <p v-if="!canApproveVariance" class="text-xs text-muted-foreground">A manager with variance approval permission must enter their PIN when needed.</p>
                <button :disabled="busy" class="min-h-12 rounded-md bg-primary px-4 font-medium text-primary-foreground disabled:opacity-50">{{ busy ? 'Closing…' : 'Confirm count and close' }}</button>
            </form>
        </section>
    </div>
</template>
