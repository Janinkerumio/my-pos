import { computed, inject, provide, ref, watch, onMounted, onBeforeUnmount } from 'vue';
import { usePage } from '@inertiajs/vue3';

const sidebarKey = Symbol('sidebar');

export function provideSidebar() {
    const page = usePage();
    const open = ref(page.props.sidebarOpen ?? true);
    const openMobile = ref(false);
    const isMobile = ref(false);
    const state = computed(() => open.value ? 'expanded' : 'collapsed');
    let mediaQuery;
    let mediaQueryHandler;

    function setOpen(value) {
        open.value = value;
    }

    function toggleSidebar() {
        if (isMobile.value) openMobile.value = !openMobile.value;
        else setOpen(!open.value);
    }

    function handleKeydown(event) {
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'b') {
            event.preventDefault();
            toggleSidebar();
        }
    }

    onMounted(() => {
        mediaQuery = window.matchMedia('(max-width: 767px)');
        isMobile.value = mediaQuery.matches;
        mediaQueryHandler = (event) => {
            isMobile.value = event.matches;
            if (!event.matches) openMobile.value = false;
        };
        mediaQuery.addEventListener('change', mediaQueryHandler);
        window.addEventListener('keydown', handleKeydown);
    });

    onBeforeUnmount(() => {
        window.removeEventListener('keydown', handleKeydown);
        mediaQuery?.removeEventListener('change', mediaQueryHandler);
    });

    watch(open, (value) => {
        document.cookie = `sidebar_state=${value};path=/;max-age=${60 * 60 * 24 * 7};SameSite=Lax`;
    });

    const sidebar = { open, openMobile, isMobile, state, setOpen, toggleSidebar };
    provide(sidebarKey, sidebar);

    return sidebar;
}

export function useSidebar() {
    const sidebar = inject(sidebarKey);

    if (!sidebar) throw new Error('useSidebar must be used inside SidebarProvider.');

    return sidebar;
}
