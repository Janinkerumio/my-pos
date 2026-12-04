<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <main id="main-content" tabindex="-1" class="flex min-w-0 flex-1 flex-col outline-none">
        <slot />
    </main>
</template>
