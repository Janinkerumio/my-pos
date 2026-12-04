<script setup>
defineProps({ user: { type: Object, required: true } });
</script>

<template>
    <section class="rounded-xl border border-border bg-card p-5">
        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Signed in as</p>
        <p class="mt-2 text-lg font-semibold">{{ user.name }}</p>
        <p class="mt-1 text-sm text-muted-foreground">{{ user.email }}</p>
    </section>
</template>
