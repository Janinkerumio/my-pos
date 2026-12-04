<script setup>
import { Link } from '@inertiajs/vue3';
import { LayoutDashboard, Settings, Package, Receipt, Warehouse, Users, SlidersHorizontal, ShoppingCart, ChartNoAxesCombined, Clock3, BriefcaseBusiness, Boxes, ChartPie, Shield, Store } from '@lucide/vue';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import AppLogo from '@/components/AppLogo.vue';
import Sidebar from '@/components/ui/sidebar/Sidebar.vue';
import { useSidebar } from '@/components/ui/sidebar/context';
import { dashboard, pos, sales, products, inventory, shifts, reports, users, masterfile } from '@/routes/app';
import { index as settingsIndex } from '@/routes/settings';
import { useCurrentUrl } from '@/composables/useCurrentUrl';

const { open, isMobile, setOpenMobile } = useSidebar();
const { isCurrentOrParentUrl } = useCurrentUrl();
const page = usePage();
const groups = computed(() => {
    const user = page.props.auth?.user;
    const permissions = user?.permissions ?? [];
    const allowed = (module) => user?.isSuperAdmin || permissions.some((permission) => permission.startsWith(`${module}.`));
    return [
        {
            key: 'overview',
            title: 'Overview',
            icon: Store,
            items: [{ title: 'Dashboard', href: dashboard(), icon: LayoutDashboard }],
        },
        {
            key: 'operations',
            title: 'Operations',
            icon: BriefcaseBusiness,
            items: [
                ...(allowed('pos') ? [{ title: 'POS', href: pos(), icon: ShoppingCart }] : []),
                ...(allowed('sales') ? [{ title: 'Sales', href: sales(), icon: Receipt }] : []),
                ...(allowed('shifts') ? [{ title: 'Shifts', href: shifts(), icon: Clock3 }] : []),
            ],
        },
        {
            key: 'stock',
            title: 'Stock & catalog',
            icon: Boxes,
            items: [
                ...(allowed('products') ? [{ title: 'Products', href: products(), icon: Package }] : []),
                ...(allowed('inventory') ? [{ title: 'Inventory', href: inventory(), icon: Warehouse }] : []),
                ...(allowed('masterfile') ? [{ title: 'Master File', href: masterfile(), icon: SlidersHorizontal }] : []),
            ],
        },
        {
            key: 'insights',
            title: 'Insights',
            icon: ChartPie,
            items: [
                ...(allowed('reports') ? [{ title: 'Reports', href: reports(), icon: ChartNoAxesCombined }] : []),
            ],
        },
        {
            key: 'administration',
            title: 'Administration',
            icon: Shield,
            items: [
                ...(allowed('users') ? [{ title: 'Users', href: users(), icon: Users }] : []),
                { title: 'Settings', href: settingsIndex(), icon: Settings },
            ],
        },
    ].filter((group) => group.items.length);
});
</script>

<template>
    <Sidebar>
        <div class="flex h-14 shrink-0 items-center border-b border-sidebar-border px-3">
            <Link :href="dashboard()" class="flex min-w-0 items-center gap-3" @click="setOpenMobile(false)">
                <AppLogo />
            </Link>
        </div>
        <nav aria-label="Main navigation" class="flex-1 space-y-1 overflow-y-auto p-2">
            <p v-if="open || isMobile" class="px-2 pb-2 pt-3 text-xs font-medium uppercase tracking-wider text-sidebar-foreground/60">Workspace</p>
            <NavMain :groups="groups" :is-current="isCurrentOrParentUrl" :collapsed="!open && !isMobile" @navigate="setOpenMobile(false)" />
        </nav>
        <div class="border-t border-sidebar-border p-2">
            <NavUser />
        </div>
    </Sidebar>
</template>
