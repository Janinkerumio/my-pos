import { computed, onMounted, ref } from 'vue';

const appearance = ref('system');
const palette = ref('neutral');
let systemListenerRegistered = false;

export const colorPalettes = [
    { value: 'neutral', label: 'Warm neutral', hue: 65, swatch: '#55483e' },
    { value: 'slate', label: 'Slate', hue: 250, swatch: '#52627a' },
    { value: 'blue', label: 'Blue', hue: 255, swatch: '#2563eb' },
    { value: 'indigo', label: 'Indigo', hue: 275, swatch: '#4f46e5', recommended: true },
    { value: 'violet', label: 'Violet', hue: 295, swatch: '#7c3aed' },
    { value: 'purple', label: 'Purple', hue: 310, swatch: '#9333ea' },
    { value: 'magenta', label: 'Magenta', hue: 330, swatch: '#c026d3' },
    { value: 'pink', label: 'Pink', hue: 350, swatch: '#db2777' },
    { value: 'rose', label: 'Rose', hue: 10, swatch: '#e11d48' },
    { value: 'red', label: 'Red', hue: 25, swatch: '#dc2626' },
    { value: 'orange', label: 'Orange', hue: 45, swatch: '#ea580c' },
    { value: 'amber', label: 'Amber', hue: 65, swatch: '#d97706' },
    { value: 'yellow', label: 'Yellow', hue: 90, swatch: '#a16207' },
    { value: 'lime', label: 'Lime', hue: 120, swatch: '#65a30d' },
    { value: 'green', label: 'Green', hue: 145, swatch: '#16a34a' },
    { value: 'emerald', label: 'Emerald', hue: 165, swatch: '#059669' },
    { value: 'mint', label: 'Mint', hue: 180, swatch: '#0f9f8f' },
    { value: 'teal', label: 'Teal', hue: 190, swatch: '#0d9488' },
    { value: 'cyan', label: 'Cyan', hue: 205, swatch: '#0891b2' },
    { value: 'sky', label: 'Sky', hue: 225, swatch: '#0284c7' },
    { value: 'ocean', label: 'Ocean', hue: 235, swatch: '#0369a1' },
    { value: 'forest', label: 'Forest', hue: 140, swatch: '#3f6212' },
    { value: 'lavender', label: 'Lavender', hue: 290, swatch: '#8b5cf6' },
    { value: 'mocha', label: 'Mocha', hue: 50, swatch: '#8b5e3c' },
];

const paletteValues = new Set(colorPalettes.map(({ value }) => value));

function storedAppearance() {
    try {
        return localStorage.getItem('appearance');
    } catch {
        return null;
    }
}

function storedPalette() {
    let value = null;

    try {
        value = localStorage.getItem('color-palette');
    } catch {
        value = null;
    }

    if (!value && typeof document !== 'undefined') {
        value = document.cookie.match(/(?:^|; )color-palette=([^;]*)/)?.[1] ?? null;
    }

    return paletteValues.has(value) ? value : 'neutral';
}

export function updateTheme(value) {
    if (typeof window === 'undefined') return;

    const dark = value === 'dark'
        || (value === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);

    document.documentElement.classList.toggle('dark', dark);
}

export function updatePalette(value) {
    if (typeof document === 'undefined' || !paletteValues.has(value)) return;

    palette.value = value;
    document.documentElement.dataset.palette = value;

    try {
        localStorage.setItem('color-palette', value);
    } catch {
        // The cookie still keeps the palette in sync after a full page load.
    }

    document.cookie = `color-palette=${value};path=/;max-age=${60 * 60 * 24 * 365};SameSite=Lax`;
}

export function initializeTheme() {
    if (typeof window === 'undefined') return;

    const value = storedAppearance() || 'system';
    appearance.value = value;
    palette.value = storedPalette();
    document.documentElement.dataset.palette = palette.value;
    updateTheme(value);

    if (!systemListenerRegistered) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if ((storedAppearance() || 'system') === 'system') updateTheme('system');
        });
        systemListenerRegistered = true;
    }
}

function saveAppearanceCookie(value) {
    document.cookie = `appearance=${value};path=/;max-age=${60 * 60 * 24 * 365};SameSite=Lax`;
}

export function useAppearance() {
    const resolvedAppearance = computed(() => {
        if (appearance.value !== 'system') return appearance.value;

        return typeof window !== 'undefined'
            && window.matchMedia('(prefers-color-scheme: dark)').matches
            ? 'dark'
            : 'light';
    });

    onMounted(() => {
        appearance.value = storedAppearance() || 'system';
        palette.value = storedPalette();
    });

    function updateAppearance(value) {
        appearance.value = value;

        try {
            localStorage.setItem('appearance', value);
        } catch {
            // The cookie still keeps the server-rendered shell in sync.
        }

        saveAppearanceCookie(value);
        updateTheme(value);
    }

    return { appearance, palette, resolvedAppearance, updateAppearance, updatePalette };
}
