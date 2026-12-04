import { computed, ref, shallowRef, watch } from 'vue';

function readPreference(key, fallback) {
    try {
        return Number(localStorage.getItem(key)) || fallback;
    } catch {
        return fallback;
    }
}

const port = shallowRef(null);
const status = ref('disconnected');
const message = ref('');
const supported = computed(() => typeof navigator !== 'undefined' && 'serial' in navigator);
const baudRate = ref(readPreference('pos.cashDrawer.baudRate', 9600));
const kickPin = ref(readPreference('pos.cashDrawer.kickPin', 0));

watch([baudRate, kickPin], ([rate, pin]) => {
    try {
        localStorage.setItem('pos.cashDrawer.baudRate', String(rate));
        localStorage.setItem('pos.cashDrawer.kickPin', String(pin));
    } catch {
        // The connection still works when browser storage is unavailable.
    }
});

async function connect() {
    if (port.value) return true;

    if (!supported.value) {
        message.value = 'This browser does not support direct serial printer access. Use a supported desktop browser on localhost or HTTPS.';
        return false;
    }

    try {
        const selectedPort = await navigator.serial.requestPort();
        await selectedPort.open({ baudRate: baudRate.value });

        port.value = selectedPort;
        status.value = 'connected';
        message.value = 'Printer connected. Cash payments can open the drawer.';

        navigator.serial.addEventListener('disconnect', handleDisconnect);

        return true;
    } catch (error) {
        status.value = 'disconnected';
        message.value = error.name === 'NotFoundError'
            ? 'No serial device was selected.'
            : `Could not connect to the printer: ${error.message}`;

        return false;
    }
}

async function openDrawer() {
    if (!port.value || !port.value.writable) {
        status.value = 'disconnected';
        message.value = 'Sale completed. Connect the receipt printer to open the cash drawer.';

        return false;
    }

    try {
        const writer = port.value.writable.getWriter();
        try {
            await writer.write(Uint8Array.from([0x1b, 0x70, kickPin.value, 0x19, 0xfa]));
        } finally {
            writer.releaseLock();
        }
        message.value = 'Cash drawer opened.';

        return true;
    } catch (error) {
        status.value = 'disconnected';
        message.value = `Sale completed, but the drawer could not be opened: ${error.message}`;

        return false;
    }
}

async function disconnect() {
    if (!port.value) return;

    try {
        if (port.value.readable || port.value.writable) await port.value.close();
    } catch (error) {
        message.value = `Could not close the printer connection: ${error.message}`;
    } finally {
        navigator.serial?.removeEventListener('disconnect', handleDisconnect);
        port.value = null;
        status.value = 'disconnected';
        message.value = 'Printer disconnected.';
    }
}

function handleDisconnect(event) {
    if (event.target !== port.value) return;

    port.value = null;
    status.value = 'disconnected';
    message.value = 'The printer disconnected. Reconnect it before the next cash sale.';
}

export function useCashDrawer() {
    return { status, message, supported, baudRate, kickPin, connect, disconnect, openDrawer };
}
