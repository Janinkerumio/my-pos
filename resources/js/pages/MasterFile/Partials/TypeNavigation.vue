<script setup>
defineProps({ types: { type: Array, default: () => [] }, selectedKey: { type: String, default: null } });
defineEmits(['select']);
</script>

<template>
    <nav class="flex gap-2 overflow-x-auto lg:flex-col lg:overflow-visible" aria-label="Master file types">
        <button v-for="type in types" :key="type.key" type="button" class="shrink-0 rounded-md border px-3 py-3 text-left text-sm font-medium" :class="selectedKey === type.key ? 'border-primary bg-primary/5 text-foreground' : 'border-border text-muted-foreground hover:bg-muted'" @click="$emit('select', type.key)">{{ type.label }}</button>
    </nav>
</template>
