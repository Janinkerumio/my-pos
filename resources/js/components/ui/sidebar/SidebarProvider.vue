<script setup>
import { provideSidebar } from './context';

provideSidebar();
</script>

<template>
    <div class="min-h-svh w-full">
        <slot />
    </div>
</template>
