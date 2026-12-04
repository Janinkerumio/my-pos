import { clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...values) {
    return twMerge(clsx(values));
}

export function toUrl(route) {
    return typeof route === 'string' ? route : route?.url ?? '/';
}
