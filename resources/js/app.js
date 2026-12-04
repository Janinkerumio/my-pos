import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h, Fragment } from 'vue';
import { Toaster } from 'vue-sonner';
import 'vue-sonner/style.css';
import ConfirmationDialogHost from '@/components/ConfirmationDialogHost.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import TerminalLayout from '@/layouts/TerminalLayout.vue';
import { initializeTheme } from '@/composables/useAppearance';
import { initializeFlashToast } from '@/lib/flashToast';

const pages = import.meta.glob('./pages/**/*.vue');
const appName = import.meta.env.VITE_APP_NAME || 'My POS';

initializeTheme();
initializeFlashToast();

createInertiaApp({
    title: (title) => title ? `${title} - ${appName}` : appName,
    resolve: async (name) => {
        const page = pages[`./pages/${name}.vue`];

        if (!page) {
            throw new Error(`Page component not found: ${name}`);
        }

        return page();
    },
    layout: (name) => {
        if (name === 'Welcome' || name.startsWith('errors/')) return null;
        if (name.startsWith('auth/')) return AuthLayout;
        if (name.toLowerCase().startsWith('settings/')) return AppLayout;
        if (name.startsWith('Pos/')) return TerminalLayout;

        return AppLayout;
    },
    withApp(app) {
        app.directive('focus', {
            mounted(element, binding) {
                if (binding.value !== false) element.focus();
            },
        });
    },
    setup({ el, App, props, plugin }) {
        createApp({
            render: () =>
                h(Fragment, null, [
                    h(App, props),
                    h(ConfirmationDialogHost),
                    h(Toaster, {
                        position: 'top-right',
                        richColors: true,
                        closeButton: true,
                    }),
                ]),
        })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
