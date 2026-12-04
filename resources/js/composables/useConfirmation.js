import { reactive } from 'vue';

const dialog = reactive({
    open: false,
    title: 'Are you sure?',
    description: '',
    confirmText: 'Confirm',
    variant: 'default',
});

let resolveConfirmation = null;

export function useConfirmation() {
    function confirm(options = {}) {
        if (resolveConfirmation) resolveConfirmation(false);

        dialog.title = options.title ?? 'Are you sure?';
        dialog.description = options.description ?? '';
        dialog.confirmText = options.confirmText ?? 'Confirm';
        dialog.variant = options.variant ?? 'default';
        dialog.open = true;

        return new Promise((resolve) => {
            resolveConfirmation = resolve;
        });
    }

    function settle(confirmed) {
        dialog.open = false;
        const resolve = resolveConfirmation;
        resolveConfirmation = null;
        resolve?.(confirmed);
    }

    return { dialog, confirm, settle };
}
