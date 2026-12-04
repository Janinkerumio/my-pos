import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

const toastTypes = new Set(['success', 'info', 'warning', 'error']);

export function initializeFlashToast() {
    router.on('flash', (event) => {
        const flash = event.detail?.flash?.toast;

        if (!flash || !toastTypes.has(flash.type) || typeof flash.message !== 'string') {
            return;
        }

        toast[flash.type](flash.message);
    });
}
