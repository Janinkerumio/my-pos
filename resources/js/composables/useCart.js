import { computed, ref } from 'vue';

function makeUuid() {
    return globalThis.crypto?.randomUUID?.() ?? 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (char) => {
        const value = Math.floor(Math.random() * 16);
        return (char === 'x' ? value : (value & 0x3) | 0x8).toString(16);
    });
}

export function useCart() {
    const items = ref([]);
    const clientUuid = ref(makeUuid());
    const activeTicket = ref(false);
    const total = computed(() => items.value.reduce((sum, item) => {
        const gross = roundHalfUp(item.price_cents * Math.round(item.quantity * 1000), 1000);
        const rate = item.tax_rate_bps;
        const tax = item.tax_is_inclusive
            ? roundHalfUp(gross * rate, 10000 + rate)
            : roundHalfUp(gross * rate, 10000);

        return sum + (item.tax_is_inclusive ? gross : gross + tax);
    }, 0));

    function changed() {
        if (!activeTicket.value) clientUuid.value = makeUuid();
    }
    function rotateAttempt() { changed(); }

    function add(product) {
        const item = items.value.find((row) => row.id === product.id);
        if (item) item.quantity = Math.round((item.quantity + 1) * 1000) / 1000;
        else items.value.push({
            id: product.id,
            name: product.name,
            unit: product.unit?.abbreviation ?? product.unit?.name ?? 'unit',
            price_cents: product.price_cents,
            quantity: 1,
            tax_rate_bps: product.tax?.rate_bps ?? 0,
            tax_is_inclusive: product.tax?.is_inclusive ?? true,
        });
        changed();
    }

    function adjust(item, amount) {
        item.quantity = Math.round((item.quantity + amount) * 1000) / 1000;
        if (item.quantity <= 0) items.value = items.value.filter((row) => row !== item);
        changed();
    }

    function setQuantity(item, quantity) {
        if (!Number.isFinite(quantity) || quantity <= 0) return remove(item);
        item.quantity = Math.round(quantity * 1000) / 1000;
        changed();
    }

    function remove(item) {
        items.value = items.value.filter((row) => row !== item);
        changed();
    }

    function clear() {
        items.value = [];
        activeTicket.value = false;
        changed();
    }

    function restore(ticket) {
        items.value = ticket.items.map((item) => ({ ...item }));
        clientUuid.value = ticket.client_uuid;
        activeTicket.value = true;
    }

    return { items, clientUuid, total, add, adjust, setQuantity, remove, clear, restore, rotateAttempt };
}

function roundHalfUp(numerator, denominator) {
    return Math.floor((numerator * 2 + denominator) / (denominator * 2));
}
