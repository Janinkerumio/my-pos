<script setup>
import { cva } from 'class-variance-authority';
import { computed } from 'vue';
import { cn } from '@/lib/utils';

defineOptions({ inheritAttrs: false });

const props = defineProps({
    as: { type: [String, Object], default: 'button' },
    variant: { type: String, default: 'default' },
    size: { type: String, default: 'default' },
    type: { type: String, default: 'button' },
});

const buttonVariants = cva('inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-[transform,color,background-color,border-color] duration-150 active:scale-[0.98] motion-reduce:active:scale-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50', {
    variants: {
        variant: {
            default: 'bg-primary text-primary-foreground hover:bg-primary/90',
            destructive: 'bg-destructive text-white hover:bg-destructive/90',
            outline: 'border border-input bg-background hover:bg-accent hover:text-accent-foreground',
            secondary: 'bg-secondary text-secondary-foreground hover:bg-secondary/80',
            ghost: 'hover:bg-accent hover:text-accent-foreground',
            link: 'text-primary underline-offset-4 hover:underline',
        },
        size: {
            default: 'min-h-11 px-4 py-2',
            sm: 'min-h-11 rounded-md px-3',
            lg: 'min-h-12 rounded-md px-8',
            icon: 'size-11',
            touch: 'min-h-12 min-w-12 px-4',
            pay: 'min-h-14 min-w-14 px-6 text-base font-semibold',
        },
    },
    defaultVariants: { variant: 'default', size: 'default' },
});

const classes = computed(() => cn(buttonVariants({ variant: props.variant, size: props.size }), props.class));
</script>

<template>
    <component :is="as" v-bind="$attrs" :type="as === 'button' ? type : undefined" :class="classes">
        <slot />
    </component>
</template>
