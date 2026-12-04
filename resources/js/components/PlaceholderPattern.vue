<template>
    <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-[inherit] opacity-60" aria-hidden="true">
        <svg class="absolute inset-0 size-full stroke-border" fill="none">
            <defs>
                <pattern id="placeholder-grid" width="24" height="24" patternUnits="userSpaceOnUse">
                    <path d="M24 0H0V24" stroke-width="1" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#placeholder-grid)" />
        </svg>
    </div>
</template>
