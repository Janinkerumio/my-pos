export function getInitials(name = '') {
    const words = name.trim().split(/\s+/u).filter(Boolean);

    if (words.length === 0) return '';
    if (words.length === 1) return Array.from(words[0])[0].toUpperCase();

    return `${Array.from(words[0])[0]}${Array.from(words.at(-1))[0]}`.toUpperCase();
}

export function useInitials() {
    return { getInitials };
}
