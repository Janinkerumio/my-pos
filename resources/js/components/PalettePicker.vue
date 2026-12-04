<script setup>
import { Check } from '@lucide/vue';
import { colorPalettes, useAppearance } from '@/composables/useAppearance';

const { palette, updatePalette } = useAppearance();
</script>

<template>
    <div>
        <div class="mb-4">
            <h3 class="text-sm font-medium">Color palette</h3>
            <p class="mt-1 text-sm text-muted-foreground">Choose an accent color for this device. Indigo is a balanced starting point for POS screens.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" role="radiogroup" aria-label="Color palette">
            <button
                v-for="option in colorPalettes"
                :key="option.value"
                type="button"
                role="radio"
                :aria-checked="palette === option.value"
                :aria-label="`${option.label}${option.recommended ? ', recommended' : ''}`"
                class="flex min-h-16 items-center gap-3 rounded-lg border border-border bg-card px-3 py-2 text-left transition-colors hover:bg-accent focus-visible:ring-2 focus-visible:ring-ring"
                :class="{ 'border-primary bg-accent': palette === option.value }"
                @click="updatePalette(option.value)"
            >
                <span class="size-7 shrink-0 rounded-full border border-black/10 shadow-sm" :style="{ backgroundColor: option.swatch }"></span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium">{{ option.label }}</span>
                    <span v-if="option.recommended" class="block text-xs text-muted-foreground">Recommended</span>
                </span>
                <Check v-if="palette === option.value" class="size-4 shrink-0 text-primary" aria-hidden="true" />
            </button>
        </div>
    </div>
</template>
