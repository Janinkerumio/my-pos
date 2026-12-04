import { usePage } from '@inertiajs/vue3';
import { computed, readonly } from 'vue';
import { toUrl } from '@/lib/utils';

export function useCurrentUrl() {
    const page = usePage();
    const currentUrl = computed(() => new URL(page.url, window.location.origin).pathname);

    function isCurrentUrl(route, url = currentUrl.value, startsWith = false) {
        const path = new URL(toUrl(route), window.location.origin).pathname;

        return startsWith ? url.startsWith(path) : url === path;
    }

    return {
        currentUrl: readonly(currentUrl),
        isCurrentUrl,
        isCurrentOrParentUrl: (route, url) => isCurrentUrl(route, url, true),
        whenCurrentUrl: (route, truthy, falsy = null) => isCurrentUrl(route) ? truthy : falsy,
    };
}
