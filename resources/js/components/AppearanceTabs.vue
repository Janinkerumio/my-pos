<script setup>
import { Check, Moon, Monitor, Sun } from '@lucide/vue';
import { useAppearance } from '@/composables/useAppearance';
import Button from '@/components/ui/button/Button.vue';

const { appearance, updateAppearance } = useAppearance();
const options = [
    { value: 'light', label: 'Light', icon: Sun },
    { value: 'dark', label: 'Dark', icon: Moon },
    { value: 'system', label: 'System', icon: Monitor },
];
</script>

<template>
    <div class="grid gap-3 sm:grid-cols-3" role="radiogroup" aria-label="Appearance">
        <Button
            v-for="option in options"
            :key="option.value"
            type="button"
            :variant="appearance === option.value ? 'secondary' : 'outline'"
            class="h-auto min-h-24 flex-col items-start justify-between p-4"
            role="radio"
            :aria-checked="appearance === option.value"
            @click="updateAppearance(option.value)"
        >
            <component :is="option.icon" class="size-5" />
            <span class="flex w-full items-center justify-between">{{ option.label }}<Check v-if="appearance === option.value" class="size-4" /></span>
        </Button>
    </div>
</template>
